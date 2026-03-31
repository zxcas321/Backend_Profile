<?php

namespace App\Services\Certification;

use App\Models\ContentHeader;
use App\Models\ContentCertification;
use App\Models\ContentCertificationItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CertificationService
{

    public function index(array $filters, bool $user)
    {
        $lang = $filters['lang'] ?? 'id';

        if ($user) {
            return ContentCertification::query()
                ->with(['items.media'])
                ->where('lang', $lang)
                ->orderByDesc('created_at')
                ->get();
        }


        return ContentHeader::query()
            ->whereHas('certification')
            ->with(['certification.items.media'])
            ->orderByDesc('created_at')
            ->get();
    }

    public function store(Request $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {

            $details = $request->input('details', []);
            $header = ContentHeader::create([]);

            foreach ($details as $lang => $detail) {

                $certification = ContentCertification::create([
                    'lang'        => $lang,
                    'title'       => $detail['title'],
                    'description' => $detail['description'] ?? null,
                    'owned_id'    => $request->header('X-User-ID'),
                    'created_by'  => $request->header('X-Username'),
                    'updated_by'  => $request->header('X-Username'),
                ]);

                $header->certification()->attach($certification->id);

                $item = $detail['items'];

                $certItem = ContentCertificationItem::create([
                    'certification_id'     => $certification->id,
                    'lang'                 => $lang,
                    'title'                => $item['title'],
                    'subtitle'             => $item['subtitle'],
                    'description'          => $item['description'] ?? null,
                    'certification_number' => $item['certification_number'],
                    'registration_date'    => $item['registration_date'],
                    'owned_id'             => $request->header('X-User-ID'),
                    'created_by'           => $request->header('X-Username'),
                    'updated_by'           => $request->header('X-Username'),
                ]);

                // 🔥 FILE upload (PATH FIX)
                if ($request->hasFile("details.$lang.items.file")) {
                    $certItem
                        ->addMediaFromRequest("details.$lang.items.file")
                        ->usingFileName("certification-{$lang}-{$certItem->id}.pdf")
                        ->toMediaCollection('file', 's3');
                }
            }

            return $header;
        });
    }

    public function show(ContentHeader $header): array
    {
        $certificationsByLang = $header->certification->groupBy('lang');

        return [
            'header_id'  => $header->id,
            'created_at' => $header->created_at,
            'updated_at' => $header->updated_at,

            'details' => $certificationsByLang->mapWithKeys(
                function ($certs, $lang) {

                    $cert = $certs->first();
                    $item = $cert->items->first(); // 🔑 AMBIL 1 ITEM SAJA

                    return [
                        $lang => [
                            'id'          => $cert->id,
                            'title'       => $cert->title,
                            'description' => $cert->description,

                            // ✅ ITEMS = OBJECT
                            'items' => $item ? [
                                'id' => $item->id,
                                'title' => $item->title,
                                'subtitle' => $item->subtitle,
                                'description' => $item->description,
                                'certification_number' => $item->certification_number,
                                'registration_date' => $item->registration_date,
                                'file_url' => optional(
                                    $item->getFirstMedia('file')
                                )?->uuid,
                            ] : null,
                        ]
                    ];
                }
            ),
        ];
    }

    public function update(int $headerId, array $payload, Request $request): void
    {
        DB::transaction(function () use ($headerId, $payload, $request) {

            $header = ContentHeader::query()
                ->whereKey($headerId)
                ->whereHas('certification')
                ->firstOrFail();

            foreach ($payload['details'] as $lang => $detail) {
                $this->updateCertification(
                    $header,
                    $lang,
                    $detail,
                    $request
                );
            }
        });
    }

    protected function updateCertification(ContentHeader $header, string $lang, array $detail, Request $request): void
    {
        // 🔥 ID SUDAH INT
        $certificationId = $detail['id'];

        $certification = $header
            ->certification()
            ->where('content_certifications.id', $certificationId)
            ->where('content_certifications.lang', $lang)
            ->firstOrFail();

        $certification->update([
            'title' => $detail['title'],
            'description' => $detail['description'] ?? null,
        ]);

        $this->updateItem(
            $certification,
            $lang,
            $detail['items'],
            $request
        );
    }

    protected function updateItem(ContentCertification $certification, string $lang, array $item, Request $request): void
    {
        // 🔥 ID SUDAH INT
        $itemId = $item['id'];

        $certItem = ContentCertificationItem::query()
            ->whereKey($itemId)
            ->where('certification_id', $certification->id)
            ->firstOrFail();

        $certItem->update([
            'title' => $item['title'],
            'subtitle' => $item['subtitle'],
            'description' => $item['description'] ?? null,
            'certification_number' => $item['certification_number'],
            'registration_date' => $item['registration_date'],
        ]);

        if ($request->hasFile("details.$lang.items.file")) {
            $certItem
                ->clearMediaCollection('file')
                ->addMediaFromRequest("details.$lang.items.file")
                ->toMediaCollection('file', 's3');
        }
    }

    public function delete(int $headerId, Request $request): void
    {
        DB::transaction(function () use ($headerId, $request) {

            $header = ContentHeader::query()
                ->whereKey($headerId)
                ->whereHas('certification')
                ->firstOrFail();

            // 🔥 DELETE CERTIFICATION SAJA
            foreach ($header->certification as $certification) {
                $certification->deleted_by = $request->header('X-Username');
                $certification->save();
                $certification->delete(); // soft delete
            }

            // 🔥 SOFT DELETE HEADER
            $header->delete();
        });
    }
}
