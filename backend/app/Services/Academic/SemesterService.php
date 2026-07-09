<?php

namespace App\Services\Academic;

use App\Models\Semester;
use App\Services\BaseService;

class SemesterService extends BaseService
{
    protected function model(): string
    {
        return Semester::class;
    }
}
