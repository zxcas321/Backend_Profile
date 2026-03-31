<?php

namespace App\Http\Controllers;

use InvalidArgumentException;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Facades\Sqids;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyProfile\CompanyProfileStoreRequest;
use App\Http\Requests\CompanyProfile\CompanyProfileUpdateRequest;
use App\Http\Resources\CompanyProfile\AdminResource;
use App\Http\Resources\CompanyProfile\CompanyProfileFormResource;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\CompanyProfile\CompanyProfileResource;
use App\Http\Resources\CompanyProfile\UserResource;
use App\Models\ContentHeader;
use App\Services\Company\CompanyProfileService;

class CompanyProfileController extends Controller
{
    public function __construct(
        protected CompanyProfileService $companyProfileService
    ) {}

    public function index(Request $request)
    {
        $data = $this->companyProfileService->index($request->all(), false);

        return $this->successResponse(
            AdminResource::collection($data)
        );
    }

    public function indexUser(Request $request)
    {
        $data = $this->companyProfileService->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($data)
        );
    }

    public function store(CompanyProfileStoreRequest $request)
    {
        $this->companyProfileService->create(
            $request->validatedData()
        );

        return $this->successResponse(null, 'Create success', 201);
    }

    public function show(int $header)
    {
        $data = $this->companyProfileService->show($header);

        return $this->successResponse(
            new CompanyProfileFormResource($data)
        );
    }

    public function update(CompanyProfileUpdateRequest $request, int $header)
    {
        $contentHeader = $this->companyProfileService->resolveHeader($header);

        $this->companyProfileService->update(
            $contentHeader,
            $request->validatedData()
        );

        return $this->successResponse(null, 'Update success');
    }

    public function destroy(int $header)
    {
        $contentHeader = ContentHeader::findOrFail($header);

        $this->companyProfileService->delete($contentHeader);

        return $this->successResponse(null, 'Delete success');
    }
}
