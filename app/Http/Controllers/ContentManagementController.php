<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Management\ContentManagementStoreRequest;
use App\Http\Requests\Management\ContentManagementUpdateRequest;
use App\Http\Resources\Management\AdminResource;
use App\Http\Resources\Management\UserResource;
use App\Models\ContentHeader;
use App\Services\Management\ManagementService;

class ContentManagementController extends Controller
{
    public function __construct(
        protected ManagementService $ManagementService
    ) {}

    public function index(Request $request)
    {
        $data = $this->ManagementService->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($data)
        );
    }

    public function indexUser(Request $request)
    {

        $data = $this->ManagementService->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($data)
        );
    }

    public function store(ContentManagementStoreRequest $request)
    {
        $header = $this->ManagementService->create($request);

        return response()->json([
            'message'   => 'Management created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function show(int $header_id)  // ← string → int
    {
        $header = ContentHeader::query()
            ->where('id', $header_id)
            ->whereHas('management')
            ->with(['management.media'])
            ->firstOrFail();

        $data = $this->ManagementService->show($header);

        return $this->successResponse($data, 'Success get management detail');
    }

    public function update(ContentManagementUpdateRequest $request, int $header_id)  // ← string → int
    {
        $this->ManagementService->update($header_id, $request->validatedData(), $request);

        return $this->successResponse(null, 'Update success');
    }

    public function destroy(int $header_id, Request $request)  // ← string → int
    {
        $this->ManagementService->delete($header_id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Management deleted successfully',
        ]);
    }
}