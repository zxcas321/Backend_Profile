<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Requests\Supporting\StoreSupportingProfessionRequest;
use Illuminate\Http\Request;
use App\Http\Requests\Supporting\UpdateSupportingProfessionRequest;
use App\Http\Resources\Supporting\AdminResource;
use App\Http\Resources\Supporting\UserResource;
use App\Models\ContentHeader;
use App\Services\Supporting\ContentSupportingProfessionService;

class ContentSupportingProfessionController extends Controller
{
    public function __construct(
        protected ContentSupportingProfessionService $ContentSupportingProfessionService
    ) {}

    public function index(Request $request)
    {
        $data = $this->ContentSupportingProfessionService->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($data)
        );
    }

    public function indexUser(Request $request)
    {

        $data = $this->ContentSupportingProfessionService->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($data)
        );
    }

    public function store(StoreSupportingProfessionRequest $request)
    {
        $header = $this->ContentSupportingProfessionService->create($request);

        return response()->json([
            'message'   => 'Supporting profession created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function show(int $header_id)
    {
        $header = ContentHeader::query()
            ->where('id', $header_id)
            ->whereHas('contentsupportingprofession')
            ->firstOrFail();

        $data = $this->ContentSupportingProfessionService->show($header);

        return $this->successResponse($data, 'Success get supporting detail');
    }

    public function update(UpdateSupportingProfessionRequest $request, int $header_id)  // ← string → int
    {
        $this->ContentSupportingProfessionService->update($header_id, $request->validatedData(), $request);

        return $this->successResponse(null, 'Update success');
    }

    public function destroy(Request $request, int $header_id)  // ← string → int
    {
        $this->ContentSupportingProfessionService->delete($header_id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Supporting profession deleted successfully',
        ]);
    }
}