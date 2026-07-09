<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Api\BaseController;
use App\Services\Dashboard\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function index(Request $request): JsonResponse
    {
        $student = $request->user()->student;

        if ($student === null) {
            return $this->fail('No student profile associated with this account.', 404);
        }

        return $this->ok($this->dashboard->student($student), 'Dashboard data retrieved successfully.');
    }
}
