<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Api\BaseController;
use App\Services\Dashboard\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends BaseController
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(): JsonResponse
    {
        return $this->ok($this->dashboard->superAdmin(), 'Dashboard data retrieved successfully.');
    }

    public function analytics(): JsonResponse
    {
        return $this->ok($this->dashboard->superAdmin(), 'Analytics retrieved successfully.');
    }
}
