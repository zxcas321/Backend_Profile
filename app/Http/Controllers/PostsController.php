<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostResource;
use App\Http\Resources\Post\PostFormResource;
use App\Http\Resources\Post\UserResource;
use App\Services\Post\PostService;
use App\Models\ContentHeader;

class PostsController extends Controller
{
    public function __construct(
        protected PostService $service
    ){}
    
    public function index(Request $request)
    {
        $index = $this->service->index($request->all(), false);

        return $this->successResponse(
            PostResource::collection($index)
        );
    }

    public function indexUser(Request $request)
    {
        $index = $this->service->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($index)
        );
    }

    public function showBySlug(Request $request, string $slug)
    {
        $slug = $this->service->showbySlug($request->all(), $slug);

        return $this->successResponse(
            new UserResource($slug)
        ); 
    }

    public function show(ContentHeader $header)
    {
        $post = $header->posts()->with('parent', 'media')->get();
        return new PostFormResource([
            'header_id' => $header->id,
            'details'   => $post,
        ]);
    }

    public function store(PostRequest $request)
    {
        $header = $this->service->store($request);

        return response()->json([
            'success'   => true,
            'message'   => 'Post created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function update(ContentHeader $header, PostRequest $request)
    {
        $this->service->update($header, $request);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
        ]);
    }

    public function destroy(int $header)
    {
        return $this->service->destroy($header);
    }
}
