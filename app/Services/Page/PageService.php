<?php

namespace App\Services\Page;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PageService
{
    public function getAll(array $filters)
    {
        return Page::query()
            ->when(isset($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['parent_id']), fn($q) => $q->where('parent_id', $filters['parent_id']))
            ->orderBy('order')
            ->get();
    }

    public function findBySlug(string $slug): ?Page
    {
        return Page::where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }

    public function create(Request $request): Page
    {
        return DB::transaction(function () use ($request) {
            $details = $request->validated();

            return Page::create([
                'owner_id'   => $request->header('X-User-ID') ?? null,
                'title'      => $details['title'],
                'slug'       => $details['slug'] ?? Str::slug($details['title']),
                'status'     => $details['status'] ?? 'draft',
                'parent_id'  => $details['parent_id'] ?? null,
                'order'      => $details['order'] ?? 0,
                'created_by' => $request->header('X-Username') ?? null,
                'updated_by' => $request->header('X-Username') ?? null,
            ]);
        });
    }

    public function update(Page $page, Request $request): Page
    {
        return DB::transaction(function () use ($page, $request) {
            $details = $request->validated();

            $page->update([
                'title'      => $details['title'],
                'slug'       => $details['slug'] ?? $page->slug,
                'status'     => $details['status'] ?? $page->status,
                'parent_id'  => $details['parent_id'] ?? null,
                'order'      => $details['order'] ?? $page->order,
                'updated_by' => $request->header('X-Username') ?? null,
            ]);

            return $page->fresh();
        });
    }

    public function delete(Page $page, Request $request): void
    {
        DB::transaction(function () use ($page, $request) {
            $page->update(['updated_by' => $request->header('X-Username') ?? null]);
            $page->delete();
        });
    }
}