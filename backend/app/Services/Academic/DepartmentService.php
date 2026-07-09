<?php

namespace App\Services\Academic;

use App\Models\Department;
use App\Services\BaseService;

class DepartmentService extends BaseService
{
    protected function model(): string
    {
        return Department::class;
    }
}
