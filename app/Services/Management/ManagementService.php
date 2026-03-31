<?php

namespace App\Services\Management;

use App\Models\ContentHeader;
use App\Models\ContentManagement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ManagementService
{
    public function index(array $filters, bool $user)
    {
        $lang = $filters['lang'] ?? 'id';

        if ($user) {
            // PUBLIC → ambil per language
            return ContentManagement::query()
                ->with('media')
                ->where('lang', $lang)
                ->orderBy('sequence_number')
                ->get();
        }

        // ADMIN → ambil header + semua detail
        return ContentHeader::query()
            ->whereHas('management')
            ->with(['management.media'])
            ->orderByDesc('created_at')
            ->get();
    }

    public function show(ContentHeader $header): array
    {
        $byLang = $header->management->groupBy('lang');

        return [
            'header_id' => $header->id,
            'created_at' => $header->created_at,
            'updated_at' => $header->updated_at,
            'details' => $byLang->mapWithKeys(
                function ($items, $lang) {
                    $item = $items->first();

                    return [
                        $lang => [
                            'id' => $item->id,
                            'type' => $item->type,
                            'sequence_number' => $item->sequence_number,
                            'start_period' => $item->start_period,
                            'end_period' => $item->end_period,
                            'name' => $item->name,
                            'position' => $item->position,
                            'description' => $item->description,
                            'photo_url' => optional(
                                $item->getFirstMedia('photo')
                            )?->uuid,
                        ],
                    ];
                }
            ),
        ];
    }
    public function create(Request $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {

            $details = $request->input('details', []);
            $header = ContentHeader::create([]);

            foreach ($details as $index => $detail) {

                $lang = $detail['lang'];

                $management = ContentManagement::create([
                    'owned_id'        => $request->header('X-User-ID'),
                    'created_by'      => $request->header('X-Username'),
                    'updated_by'      => $request->header('X-Username'),

                    'type'            => $detail['type'],
                    'sequence_number' => $detail['sequence_number'],
                    'start_period'    => $detail['start_period'],
                    'end_period'      => $detail['end_period'] ?? null,

                    'lang'            => $lang,
                    'name'            => $detail['name'],
                    'position'        => $detail['position'],
                    'description'     => $detail['description'],
                ]);

                if ($request->hasFile("details.$index.photo")) {
                    $management
                        ->addMediaFromRequest("details.$index.photo")
                        ->usingFileName("management-{$lang}-{$management->id}.jpg")
                        ->toMediaCollection('photo', 's3');
                }

                $header->management()->attach($management->id);
            }

            return $header;
        });
    }

    public function update(int $headerId, array $payload, Request $request): void
    {
        DB::transaction(function () use ($headerId, $payload, $request) {

            $header = ContentHeader::query()
                ->whereKey($headerId)
                ->whereHas('management')
                ->firstOrFail();

            foreach ($payload['details'] as $index => $detail) {

                // Ikuti pola company profile — whereKey + filter lang
                $management = $header->management()
                    ->whereKey($detail['id'])
                    ->where('content_managements.lang', $detail['lang'])
                    ->firstOrFail();

                $management->update([
                    'type'            => $detail['type'],
                    'sequence_number' => $detail['sequence_number'],
                    'start_period'    => $detail['start_period'],
                    'end_period'      => $detail['end_period'] ?? null,
                    'name'            => $detail['name'],
                    'position'        => $detail['position'],
                    'description'     => $detail['description'],
                    'updated_by'      => $payload['updated_by'],
                ]);

                // Handle photo
                if ($request->hasFile("details.$index.photo")) {
                    $management->clearMediaCollection('photo');
                    $management
                        ->addMediaFromRequest("details.$index.photo")
                        ->usingFileName("management-{$detail['lang']}-{$management->id}.jpg")
                        ->toMediaCollection('photo', 's3');
                }
            }
        });
    }

    public function delete(int $headerId, Request $request): void
    {
        DB::transaction(function () use ($headerId, $request) {

            $header = ContentHeader::query()
                ->where('id', $headerId)
                ->whereHas('management')
                ->firstOrFail();

            foreach ($header->management as $management) {
                $management->deleted_by = $request->header('X-Username');
                $management->save();
                $management->delete();
            }
            $header->delete();
        });
    }
}
