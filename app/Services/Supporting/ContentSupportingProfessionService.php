<?php

namespace App\Services\Supporting;

use Illuminate\Support\Facades\DB;
use App\Models\ContentHeader;
use App\Models\ContentSupportingProfession;
use Illuminate\Http\Request;

class ContentSupportingProfessionService
{
    public function index(array $filters, bool $user)
    {
        $lang = $filters['lang'] ?? 'id';

        if ($user) {
            return ContentSupportingProfession::query()
                ->select(['id', 'lang', 'title', 'description'])
                ->where('lang', $lang)
                ->get();
        }

        return ContentHeader::query()
            ->with('contentsupportingprofession')
            ->whereHas('contentsupportingprofession')
            ->orderByDesc('created_at')
            ->get();
    }

    public function show(ContentHeader $header): array
    {
        $byLang = $header->contentsupportingprofession->groupBy('lang');

        return [
            'header_id'  => $header->id,  // ← integer langsung
            'created_at' => $header->created_at,
            'updated_at' => $header->updated_at,
            'details' => $byLang->mapWithKeys(function ($items, $lang) {
                $item = $items->first();

                return [
                    $lang => [
                        'id'          => $item->id,  // ← integer langsung
                        'title'       => $item->title,
                        'description' => $item->description,
                    ],
                ];
            }),
        ];
    }

    public function create(Request $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {

            $details = $request->input('details', []);
            $header       = ContentHeader::create([]);

            foreach ($details as $detail) {
                $profession = ContentSupportingProfession::create([
                    'owned_id'    => $request->header('X-User-ID'),
                    'created_by'  => $request->header('X-Username'),
                    'updated_by'  => $request->header('X-Username'),
                    'lang'        => $detail['lang'],
                    'title'       => $detail['title'],
                    'description' => $detail['description'],
                ]);

                $header->contentsupportingprofession()->attach($profession->id);
            }

            return $header;
        });
    }

    public function update(int $headerId, array $payload, Request $request): void  // ← string → int
    {
        DB::transaction(function () use ($headerId, $payload, $request) {

            $header = ContentHeader::query()
                ->whereKey($headerId)
                ->whereHas('contentsupportingprofession')
                ->firstOrFail();

            foreach ($payload['details'] as $detail) {

                // Ikuti pola company profile — explicit table name
                $supporting = $header
                    ->contentsupportingprofession()
                    ->whereKey($detail['id'])
                    ->where('content_supporting_professions.lang', $detail['lang'])
                    ->firstOrFail();

                $supporting->update([
                    'title'       => $detail['title'],
                    'description' => $detail['description'],
                    'updated_by'  => $payload['updated_by'],
                ]);
            }
        });
    }

    public function delete(int $headerId, Request $request): void  // ← string → int
    {
        DB::transaction(function () use ($headerId, $request) {

            $header = ContentHeader::query()
                ->where('id', $headerId)
                ->whereHas('contentsupportingprofession')
                ->firstOrFail();

            foreach ($header->contentsupportingprofession as $supporting) {
                $supporting->deleted_by = $request->header('X-Username');
                $supporting->save();
                $supporting->delete();
            }

            $header->delete();
        });
    }
}
