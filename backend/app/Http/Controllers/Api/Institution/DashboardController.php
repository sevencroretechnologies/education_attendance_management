<?php

namespace App\Http\Controllers\Api\Institution;

use App\Http\Controllers\Api\BaseController;
use App\Services\Dashboard\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(Request $request): JsonResponse
    {
        $institution = $request->user()->institution;

        if ($institution === null) {
            return $this->fail('No institution associated with this account.', 404);
        }

        return $this->ok($this->dashboard->institution($institution), 'Dashboard data retrieved successfully.');
    }

    public function analytics(Request $request): JsonResponse
    {
        return $this->index($request);
    }
}
