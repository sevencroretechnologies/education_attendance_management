<?php

namespace App\Http\Controllers\Api\Faculty;

use App\Http\Controllers\Api\BaseController;
use App\Services\Dashboard\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(Request $request): JsonResponse
    {
        $faculty = $request->user()->faculty;

        if ($faculty === null) {
            return $this->fail('No faculty profile associated with this account.', 404);
        }

        return $this->ok($this->dashboard->faculty($faculty), 'Dashboard data retrieved successfully.');
    }
}
