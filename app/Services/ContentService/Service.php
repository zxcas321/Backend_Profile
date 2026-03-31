<?php

namespace App\Services\ContentService;

use App\Models\ContentHeader;
use Illuminate\Http\Request;
use App\Models\ContentService;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\ContentService\ContentServiceRequest;
use App\Facades\Sqids;

class Service
{
    private function user(bool $user): array
    {
        return $user
            ? [
                'id','lang','title','category',
                'description','parent_id',
            ]
            : [
                'id','lang','title','category','description',
                'parent_id','created_by','updated_by',
            ];
    }

    public function index(array $filters, bool $user)
    {
        $lang = $user ? ($filters['lang'] ?? 'id') : 'id'; 
        return ContentService::with('header', 'childrenRecursive')
            ->whereNull('parent_id')
            ->select($this->user($user))
            ->where('lang', $lang)
            ->get();
    }

    public function category(array $filters)
    {
        return ContentService::with([
                'childrenRecursive',
                'header'
            ])
            ->whereNull('parent_id')
            ->get();
    }

    public function store(Request $request): ContentHeader
    {
        return DB::transaction(function () use ($request) {

            $parentByLang = collect();

            if ($request->filled('header_id')) {
                $parentByLang = ContentService::whereHas('header', function ($q) use ($request) {
                    $q->where('content_headers.id', $request->header_id);
                })
                ->get()
                ->keyBy('lang');
            }

            $header = ContentHeader::create([]);

            foreach ($request->input('details', []) as $detail) {
                $service = ContentService::create([
                    'parent_id'   => $detail['parent_id'],
                    'title'       => $detail['title'],
                    'category'    => $detail['category'],
                    'description' => $detail['description'],
                    'lang'        => $detail['lang'],
                    'owned_id'    => $request->header('X-User-ID'),
                    'created_by'  => $request->header('X-Username'),
                    'updated_by'  => $request->header('X-Username'),
                ]);

                $header->contentService()->save($service);
            }

            return $header;
        });
    }

    public function update(ContentHeader $header, Request $request): void
    {
        DB::transaction(function () use ($header, $request) {
            $parentByLang = collect();

            if ($request->filled('header_id')) {
                $parentByLang = ContentService::whereHas('header', function ($q) use ($request) {
                    $q->where('content_headers.id', $request->parent_header_id);
                })
                ->get()
                ->keyBy('lang');
            }

            foreach ($request->input('details', []) as $detail) {
                $content = $header->contentService()
                    ->where('lang', $detail['lang'])
                    ->first();

                if ($content) {
                    $content->update([
                        'title'       => $detail['title'],
                        'category'    => $detail['category'] ?? null,
                        'description' => $detail['description'] ?? null,
                        'parent_id'   => $detail['parent_id'],                 
                        'updated_by'  => $request->header('X-Username'),
                    ]);
                } else {
                    $header->contentService()->create([
                        'owned_id'    => $request->header('X-User-ID'),
                        'lang'        => $detail['lang'],
                        'title'       => $detail['title'],
                        'category'    => $detail['category'] ?? null,
                        'description' => $detail['description'] ?? null,
                        'parent_id'   => $parentId,               
                        'created_by'  => $request->header('X-Username'),
                        'updated_by'  => $request->header('X-Username'),
                    ]);
                }
            }
        });
    }

    public function destroy(int $header)
    {
        $header = ContentHeader::findOrFail($header);

        DB::transaction(function () use ($header) {
            $header->contentService()
                ->whereNull('parent_id')
                ->get()
                ->each(function ($service) {
                    $this->softDeleteServiceTree($service);
                });
            $header->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Service and all children soft-deleted successfully',
        ]);
    }

    private function softDeleteServiceTree(ContentService $service): void
    {
        $service->children()->get()->each(function ($child) {
            $this->softDeleteServiceTree($child);
        });

        $service->update([
            'deleted_by' => request()->header('X-Username'),
        ]);

        $service->delete();
    }

}
