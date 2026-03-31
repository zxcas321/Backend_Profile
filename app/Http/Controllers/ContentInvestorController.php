<?php

namespace App\Http\Controllers;

use InvalidArgumentException;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use App\Models\ContentHeader;
use App\Http\Requests\Investor\InvestorRequest;
use App\Http\Resources\Investor\AdminResource;
use App\Http\Resources\Investor\UserResource;
use App\Http\Resources\Investor\ShowResource;
use App\Http\Resources\Investor\InvestorCategoriesResource;
use App\Services\Investor\InvestorService;

class ContentInvestorController extends Controller
{
    public function __construct(
        protected InvestorService $service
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
        $index = $this->service->index($request->all(), true);

        return $this->successResponse(
            UserResource::collection($index)
        );
    }

    public function category(Request $request)
    {
        $category = $this->service->category($request->all());

        return $this->successResponse(
            InvestorCategoriesResource::collection($category)
        );
    }

    public function allCategory(Request $request)
    {
        $category = $this->service->allCategory($request->all());

        return $this->successResponse(
            InvestorCategoriesResource::collection($category)
        );
    }

    public function show(ContentHeader $header)
    {
        $investor = $header->investors()->with('category', 'media')->get();

        if ($investor->isEmpty()) {
            abort(404, 'Content Investor not found');
        }

        return $this->successResponse(
            new ShowResource([
                'header_id' => $header->id,
                'details'   => $investor,
            ])
        );
    }

    public function store(InvestorRequest $request)
    {
        $store = $this->service->store($request);
        return $this->successResponse('Investor created successfully', 201);
    }

    public function update(ContentHeader $header, InvestorRequest $request)
    {
        $update = $this->service->update($header, $request);
        return $this->successResponse('Investor updated successfully', 200);
    }

    public function delete(int $header)
    {
        $delete = $this->service->delete($header);
        return $this->successResponse('Investor delete successfully', 200);
    }
}
