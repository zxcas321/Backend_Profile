<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Banner\BannerRequest;
use App\Http\Resources\Banner\BannerResource;
use App\Models\Banner;
use App\Services\Banner\BannerService;

class BannerController extends Controller
{
    public function __construct(
        protected BannerService $bannerService
    ) {}

    // 🔹 Admin - list all banners
    public function index(Request $request)
    {
        $banners = $this->bannerService->getAll($request->all());

        return $this->successResponse(
            BannerResource::collection($banners)
        );
    }

    // 🔹 Public - list active banners only
    public function indexPublic()
    {
        $banners = $this->bannerService->getActive();

        return $this->successResponse(
            BannerResource::collection($banners)
        );
    }

    // 🔹 Detail banner (admin)
    public function show(Banner $banner)
    {
        return $this->successResponse(
            new BannerResource($banner)
        );
    }

    // 🔹 Create banner
    public function store(BannerRequest $request)
    {
        $banner = $this->bannerService->create($request->validated());

        return $this->successResponse(
            new BannerResource($banner),
            'Banner created successfully',
            201
        );
    }

    // 🔹 Update banner
    public function update(BannerRequest $request, Banner $banner)
    {
        $banner = $this->bannerService->update($banner, $request->validated());

        return $this->successResponse(
            new BannerResource($banner),
            'Banner updated successfully'
        );
    }

    // 🔹 Toggle active status
    public function toggleActive(Banner $banner)
    {
        $banner = $this->bannerService->toggleActive($banner);

        return $this->successResponse(
            new BannerResource($banner),
            'Banner status updated'
        );
    }

    // 🔹 Delete banner
    public function destroy(Banner $banner)
    {
        $this->bannerService->delete($banner);

        return $this->successResponse(null, 'Banner deleted successfully');
    }
}