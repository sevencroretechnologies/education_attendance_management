<?php

namespace App\Services\Attendance;

use App\Models\FacultyAllocation;
use App\Services\BaseService;

class FacultyAllocationService extends BaseService
{
    protected function model(): string
    {
        return FacultyAllocation::class;
    }
}
