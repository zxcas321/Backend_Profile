<?php

namespace App\Http\Controllers;

use InvalidArgumentException;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Facades\Sqids;
use Illuminate\Http\Request;
use App\Models\CompanyGovernances;
use App\Http\Requests\CompanyGovernance\CompanyGovernancesRequest;
use App\Http\Resources\CompanyGovernance\AdminResource;
use App\Http\Resources\CompanyGovernance\UserResource;
use App\Http\Resources\CompanyGovernance\ShowGovernancesResource;
use App\Services\CompanyGovernance\CompanyGovernanceService;
use App\Models\ContentHeader;

class CompanyGovernancesController extends Controller
{
    public function __construct(
      protected CompanyGovernanceService $companyGovernancesService  
    ){}

    public function index(Request $request)
    {  
        $index = $this->companyGovernancesService->index($request->all(), false);
        return $this->successResponse(
            AdminResource::collection($index)
        );
    }

    public function indexUser(Request $request)
    {
        $index = $this->companyGovernancesService->index($request->all(), false);
        return $this->successResponse(
            UserResource::collection($index)
        );
    }

    public function store(CompanyGovernancesRequest $request)
    {
        $header = $this->companyGovernancesService->store($request);
        return response()->json([
            'message' => 'Content Company Governances created successfully',
            'header_id' => $header->id,
        ], 201);
    }

    public function show(ContentHeader $header)
    {
        $governances = $header->companyGovernances()->get();
        return $this->successResponse(
            new ShowGovernancesResource([
                'header_id' => $header->id,
                'details'   => $governances,
            ])
        );
    }

    public function update(ContentHeader $header, CompanyGovernancesRequest $request)
    {
        $this->companyGovernancesService->update($header, $request);
        return response()->json([
            'success' => true,
            'message' => 'Content Company Governances updated successfully',
        ]);
    }

    public function destroy(int $header)
    {
        return $this->companyGovernancesService->destroy($header);
    }
}