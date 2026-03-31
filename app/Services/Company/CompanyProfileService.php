<?php

namespace App\Services\Company;

use App\Facades\Sqids;
use Illuminate\Support\Facades\DB;
use App\Models\ContentHeader;
use App\Models\CompanyProfile;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class CompanyProfileService
{
    public function index(array $filters, bool $user)
    {
        $lang = $filters['lang'] ?? 'id';

        if ($user) {

            return CompanyProfile::query()
                ->whereNull('parent_id')
                ->where('lang', $lang)
                ->with([
                    'children' => fn($q) => $q->where('lang', $lang)
                ])
                ->orderBy('created_at')
                ->get();
        }

        return ContentHeader::query()
            ->whereHas('companyprofile', fn($q) => $q->whereNull('parent_id'))
            ->with([
                'companyprofile' => fn($q) => $q->whereNull('parent_id'),
                'companyprofile.children.headers',
                'companyprofile.parent',
            ])
            ->get();
    }

    public function create(array $payload): ContentHeader
    {
        return DB::transaction(function () use ($payload) {

            $parentId = $payload['parent_id'] ?? null;

            $header = ContentHeader::create([]);

            foreach ($payload['details'] as $detail) {

                $companyProfile = CompanyProfile::create([
                    // ⬇️ INI KUNCI UTAMA
                    'parent_id'   => $parentId, // HEADER_ID

                    'lang'        => $detail['lang'],
                    'icon'        => $detail['icon'] ?? null,
                    'title'       => $detail['title'],
                    'subtitle'    => $detail['subtitle'] ?? null,
                    'description' => $detail['description'] ?? null,

                    'owned_id'    => $payload['owned_id'],
                    'created_by'  => $payload['created_by'],
                    'updated_by'  => $payload['updated_by'],
                ]);

                /**
                 * 3️⃣ Attach ke HEADER BARU
                 */
                $header->companyprofile()->attach($companyProfile->id);
            }

            return $header->load('companyprofile');
        });
    }


    public function update(ContentHeader $header, array $payload): ContentHeader
    {
        return DB::transaction(function () use ($header, $payload) {

            // 🔑 UPDATE parent_id SEKALI (JIKA ADA)
            if (array_key_exists('parent_id', $payload)) {
                $header->companyprofile()
                    ->update(['parent_id' => $payload['parent_id']]);
            }

            // 🔁 UPDATE MULTI-LANGUAGE
            foreach ($payload['details'] as $detail) {

                $content = $header->companyprofile()
                    ->whereKey($detail['id'])
                    ->where('content_abouts.lang', $detail['lang'])
                    ->firstOrFail();

                $content->update([
                    'icon'        => $detail['icon'] ?? null,
                    'title'       => $detail['title'],
                    'subtitle'    => $detail['subtitle'] ?? null,
                    'description' => $detail['description'] ?? null,
                    'updated_by'  => $payload['updated_by'] ?? null,
                ]);
            }

            return $header->load('companyprofile');
        });
    }



    public function resolveHeader(int $headerId): ContentHeader
    {
        return ContentHeader::findOrFail($headerId);
    }

    public function show(int $headerId): ContentHeader
    {
        return ContentHeader::query()
            ->with('companyprofile')
            ->findOrFail($headerId);
    }

    public function delete(ContentHeader $header): void
    {
        DB::transaction(function () use ($header) {

            $profiles = $header->companyprofile;

            if ($profiles->isEmpty()) {
                $header->delete();
                return;
            }

            $isRoot = $profiles->first()->parent_id === null;

            if ($isRoot) {
                $this->deleteChildrenByParentProfiles($profiles);
            }

            // 🔥 DELETE SEMUA PROFILE DI HEADER INI
            foreach ($profiles as $profile) {
                $profile->delete(); // soft delete
            }

            // 🔥 DELETE PIVOT
            $header->companyprofile()->detach();

            // 🔥 DELETE HEADER
            $header->delete();
        });
    }

    protected function deleteChildrenByParentProfiles($parentProfiles): void
    {
        // ambil semua child berdasarkan parent_id
        $childProfiles = CompanyProfile::query()
            ->whereIn('parent_id', $parentProfiles->pluck('id'))
            ->get();

        if ($childProfiles->isEmpty()) {
            return;
        }

        // group by header
        $childHeaders = $childProfiles
            ->flatMap(fn($p) => $p->headers)
            ->unique('id');

        foreach ($childHeaders as $childHeader) {
            $this->delete($childHeader); // 🔁 recursive delete
        }
    }
}
