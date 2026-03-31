<?php

namespace App\Services\Banner;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BannerService
{
    public function getAll(array $filters)
    {
        return Banner::query()
            ->when(isset($filters['is_active']), fn($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('order')
            ->get();
    }

    public function getActive()
    {
        return Banner::where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    public function create(Request $request): Banner
    {
        return DB::transaction(function () use ($request) {
            $details = $request->validated();

            if ($request->hasFile('image')) {
                $details['image'] = $request->file('image')->store('banners', 'public');
            }

            return Banner::create($details);
        });
    }

    public function update(Banner $banner, Request $request): Banner
    {
        return DB::transaction(function () use ($banner, $request) {
            $details = $request->validated();

            if ($request->hasFile('image')) {
                if ($banner->image) {
                    Storage::disk('public')->delete($banner->image);
                }
                $details['image'] = $request->file('image')->store('banners', 'public');
            }

            $banner->update($details);

            return $banner->fresh();
        });
    }

    public function toggleActive(Banner $banner): Banner
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return $banner->fresh();
    }

    public function delete(Banner $banner): void
    {
        DB::transaction(function () use ($banner) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $banner->delete();
        });
    }
}