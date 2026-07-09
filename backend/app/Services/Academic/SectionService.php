<?php

namespace App\Services\Academic;

use App\Models\Section;
use App\Services\BaseService;

class SectionService extends BaseService
{
    protected function model(): string
    {
        return Section::class;
    }
}
