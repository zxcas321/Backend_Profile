<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Page\PageRequest;
use App\Http\Resources\Page\PageResource;
use App\Models\Page;
use App\Services\Page\PageService;

class PageController extends Controller
{
    public function __construct(
        protected PageService $pageService
    ) {}

    // 🔹 Admin - list all pages
    public function index(Request $request)
    {
        $pages = $this->pageService->getAll($request->all());

        return $this->successResponse(
            PageResource::collection($pages)
        );
    }

    // 🔹 Public - get page by slug
    public function showBySlug(string $slug)
    {
        $page = $this->pageService->findBySlug($slug);

        if (!$page) {
            return $this->errorResponse('Page not found', 404);
        }

        return $this->successResponse(
            new PageResource($page)
        );
    }

    // 🔹 Create page
    public function store(PageRequest $request)
    {
        $page = $this->pageService->create($request->validated());

        return $this->successResponse(
            new PageResource($page),
            'Page created successfully',
            201
        );
    }

    // 🔹 Detail page (admin)
    public function show(Page $page)
    {
        return $this->successResponse(
            new PageResource($page)
        );
    }

    // 🔹 Update page
    public function update(PageRequest $request, Page $page)
    {
        $page = $this->pageService->update($page, $request->validated());

        return $this->successResponse(
            new PageResource($page),
            'Page updated successfully'
        );
    }

    // 🔹 Delete page
    public function destroy(Page $page)
    {
        $this->pageService->delete($page);

        return $this->successResponse(null, 'Page deleted successfully');
    }
}