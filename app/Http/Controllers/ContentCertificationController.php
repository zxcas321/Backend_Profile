<?php

namespace App\Http\Controllers;

use InvalidArgumentException;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Facades\Sqids;
use App\Http\Requests\Certification\CertificationStoreRequest;
use App\Http\Requests\Certification\CertificationUpdateRequest;
use App\Models\ContentCertification;
use Illuminate\Http\Request;
use App\Http\Requests\CertificationRequest;
use App\Http\Resources\Certification\AdminResource;
use App\Models\ContentCertificationItem;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\Certification\ContentCertificationResource;
use App\Http\Resources\Certification\UserResource;
use App\Models\ContentHeader;
use App\Services\Certification\CertificationService;

class ContentCertificationController extends Controller
{

    public function __construct(
        protected CertificationService $certificationService
    ) {}

    public function index(Request $request)
    {
        $data = $this->certificationService->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($data)
        );
    }

    public function indexUser(Request $request)
    {

        $data = $this->certificationService->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($data)
        );
    }

    public function store(CertificationStoreRequest $request)
    {
        $header = $this->certificationService->store($request);

        return response()->json([
            'message' => 'Certification created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function show(int $header)
    {
        $header = ContentHeader::query()
            ->whereKey($header)
            ->whereHas('certification')
            ->with(['certification.items.media'])
            ->firstOrFail();

        $data = $this->certificationService->show($header);

        return $this->successResponse($data, 'Success get certification detail');
    }

    public function update(CertificationUpdateRequest $request, int $header_id)
    {
        $this->certificationService->update($header_id, $request->validated(), $request);

        return $this->successResponse(null, 'Certification updated successfully');
    }


    public function destroy(int $header_id, Request $request)
    {
        $this->certificationService->delete($header_id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Certification deleted successfully'
        ]);
    }
}
