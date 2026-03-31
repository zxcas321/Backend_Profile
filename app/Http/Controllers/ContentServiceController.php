<?php

namespace App\Http\Controllers;

use App\Facades\Sqids;
use App\Models\ContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ContentHeader;
use App\Http\Requests\ContentService\ContentServiceRequest;
use App\Http\Resources\ContentService\AdminResource;
use App\Http\Resources\ContentService\UserResource;
use App\Http\Resources\ContentService\CategoryResource;
use App\Http\Resources\ContentService\ServiceFormResource;
use App\Services\ContentService\Service;


class ContentServiceController extends Controller
{
    public function __construct(
        protected Service $service
    ){}

    public function index(Request $request)
    {
        $index = $this->service->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($index)
        );
    }

    public function indexUser(Request $request)
    {
        $lang = $request->input('lang', 'id');

        if (!in_array($lang, ['id','en'])) {
            return $this->errorResponse('Invalid language', 422);
        };

        $index = $this->service->index($request->all(), true);
        return $this->successResponse(
            UserResource::collection($index)
        );
    }

    public function category(Request $request)
    {
        $category = $this->service->category($request->all());
        return $this->successResponse(
            CategoryResource::collection($category)
        );
    }

    public function store(ContentServiceRequest $request)
    {
        $header = $this->service->store($request);

        return response()->json([
            'message'   => 'Service created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function show(ContentHeader $header)
    {
        $collection = $header->contentService()->with('header')->get();

        return new ServiceFormResource($header);
    }

    public function update(ContentServiceRequest $request, ContentHeader $header)
    {
        $this->service->update($header, $request);
        return response()->json([
            'message' => 'Content Service updated successfully',
        ]);
    }

    public function destroy(int $header)
    {
        $this->service->destroy($header);

        return response()->json([
            'message' => 'Content K3 deleted successfully'
        ]);
    }
}
