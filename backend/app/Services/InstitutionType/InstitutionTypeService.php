<?php

namespace App\Services\InstitutionType;

use App\Models\InstitutionType;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class InstitutionTypeService extends BaseService
{
    protected function model(): string
    {
        return InstitutionType::class;
    }

    public function create(array $data): Model
    {
        $data['slug'] ??= Str::slug($data['name']);

        return parent::create($data);
    }
}
