<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Dashboard\DashboardService;
use App\Http\Resources\Dashboard\DashboardCount;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $service
    ){}

    public function totalCount()
    {
        $data = $this->service->totalCount();

        return $this->successResponse(
            new DashboardCount($data)
        );
    }
}
