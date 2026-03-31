<?php

namespace App\Services;

use App\Models\ContentHeader;
use App\Models\Page;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\ValidatedInput;

class PageService
{
    public function store(ValidatedInput $input): void
    {
        DB::transaction(function () use ($input) {
            $parent_id = null;

            if ($input->parent_id) {
                $parent = Page::findOrFail($input->parent_id);
                $parent_id = $parent->id;
            }

            $page = Page::create([
                'name' => $input->name,
                'slug' => $this->createSlug($input->name),
                'parent_id' => $parent_id,
                'sequence_number' => $input->sequence_number,
            ]);

            // Handle banner upload
            $page
                ->addMediaFromRequest('banner')
                ->usingFileName("menu-{$page->id}.jpg")
                ->toMediaCollection('banner', 's3');

            // Create page details
            $page->details()->createMany($input->details);
        });
    }

    public function update(ValidatedInput $input, Page $page): void
    {
        DB::transaction(function () use ($input, $page) {
            $parent_id = null;

            if ($input->parent_id) {
                $parent = Page::findOrFail($input->parent_id);
                $parent_id = $parent->id;
            }

            $page->update([
                'name' => $input->name,
                'slug' => $this->createSlug($input->name, $page->id),
                'parent_id' => $parent_id,
                'sequence_number' => $input->sequence_number,
            ]);

            // Handle banner upload - hanya update jika ada file baru
            if ($input->banner instanceof UploadedFile) {
                $page
                    ->addMediaFromRequest('banner')
                    ->usingFileName("menu-{$page->id}.jpg")
                    ->toMediaCollection('banner', 's3');
            }
            // Kalau string URL → skip, banner tidak berubah

            // Update page details
            foreach ($input->details as $detail) {
                $pageDetail = $page->details()->where('lang', $detail['lang'])->first();
                if ($pageDetail) {
                    $pageDetail->update($detail);
                } else {
                    $page->details()->create($detail);
                }
            }
        });
    }

    public function destroy(Page $page): void
    {
        $page->delete();
    }

    protected function createSlug(string $name, ?int $ignore_id = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;

        while (Page::where('slug', $slug)->where('id', '!=', $ignore_id)->exists()) {
            $rand = Str::random(4);
            $slug = "{$originalSlug}-{$rand}";
        }

        return $slug;
    }
}
