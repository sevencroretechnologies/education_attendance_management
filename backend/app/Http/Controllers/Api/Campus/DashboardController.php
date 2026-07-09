<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\BaseController;
use App\Services\Dashboard\DashboardService;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;

class DashboardController extends BaseController
{
    public function __construct(
        private readonly DashboardService $dashboard,
        private readonly TenantContext $tenant,
    ) {}

    public function index(): JsonResponse
    {
        return $this->ok($this->dashboard->campus($this->tenant->campusId()), 'Dashboard data retrieved successfully.');
    }
}
