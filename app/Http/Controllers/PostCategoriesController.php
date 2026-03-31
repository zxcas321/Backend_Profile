<?php

namespace App\Http\Controllers;

use App\Facades\Sqids;
use Illuminate\Http\Request;
use App\Models\PostCategories;
use App\Http\Requests\Post\PostCategoriesRequest;
use App\Http\Resources\Post\PostCategoriesResource;
use App\Services\Post\CategoriesService;

class PostCategoriesController extends Controller
{
    public function __construct(
        protected CategoriesService $service
    ){}

    public function index(Request $request)
    {
        $index = $this->service->index($request->all());
        return $this->successResponse(
            PostCategoriesResource::collection($index)
        );
    }

    public function store(PostCategoriesRequest $request)
    {
    }

    public function show(string $encodeId)
    {
    }

    public function update(PostCategoriesRequest $request, $encodeId)
    {
    }

    public function destroy(Request $request, $encodeId)
    {
    }
}
