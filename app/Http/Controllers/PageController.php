<?php

namespace App\Http\Controllers;

use App\Http\Requests\Page\PageStoreRequest;
use App\Http\Requests\Page\PageUpdateRequest;
use App\Http\Resources\PageListResource;
use App\Http\Resources\PageTreeResource;
use App\Http\Resources\PageUserResource;
use App\Models\Page;
use App\Rules\ExistsEncodeId;
use App\Services\PageService;
use App\Services\SqidsService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        protected PageService $pageService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::with(['children', 'details'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Success get pages.',
            'data' => PageListResource::collection($pages)
        ]);
    }

    public function indexUser()
    {
        $pages = Page::with(['children', 'details'])
            ->whereNull('parent_id')
            ->orderBy('sequence_number')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Success get pages.',
            'data' => PageUserResource::collection($pages)
        ]);
    }

    /**
     * Display listing with tree format resource
     */
    public function tree(Request $request)
    {

        $excludeId = $request->exclude_id ?? null;

        $pages = Page::with(['children'])
            ->when($request->exclude_id, function ($query) use ($excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->whereNull('parent_id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Success get pages.',
            'data' => PageTreeResource::collection($pages)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PageStoreRequest $request)
    {
        $this->pageService->store($request->safe());

        return response()->json([
            'success' => true,
            'message' => 'Page created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $header)
    {
        return response()->json([
            'success' => true,
            'message' => 'Success get page.',
            'data' => new PageListResource($header->load(['children', 'details']))
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PageUpdateRequest $request, Page $header)
    {
        $this->pageService->update($request->safe(), $header);

        return response()->json([
            'success' => true,
            'message' => 'Page updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $header)
    {
        $this->pageService->destroy($header);

        return response()->json([
            'success' => true,
            'message' => 'Page deleted successfully'
        ]);
    }
}
