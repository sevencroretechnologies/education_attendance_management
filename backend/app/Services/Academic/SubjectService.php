<?php

namespace App\Services\Academic;

use App\Models\Subject;
use App\Services\BaseService;

class SubjectService extends BaseService
{
    protected function model(): string
    {
        return Subject::class;
    }
}
