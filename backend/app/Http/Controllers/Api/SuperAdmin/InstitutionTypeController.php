<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\InstitutionType\InstitutionTypeRequest;
use App\Http\Resources\InstitutionTypeResource;
use App\Services\BaseService;
use App\Services\InstitutionType\InstitutionTypeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstitutionTypeController extends CrudController
{
    public function __construct(private readonly InstitutionTypeService $typeService) {}

    protected function service(): BaseService
    {
        return $this->typeService;
    }

    protected function resource(): string
    {
        return InstitutionTypeResource::class;
    }

    protected function singular(): string
    {
        return 'Institution type';
    }

    protected function searchable(): array
    {
        return ['name', 'slug'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'created_at'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->typeService->query()->withCount('institutions');
    }

    public function store(InstitutionTypeRequest $request): JsonResponse
    {
        $model = $this->typeService->create($request->validated());

        return $this->ok(new InstitutionTypeResource($model), 'Institution type created successfully.', 201);
    }

    public function update(InstitutionTypeRequest $request, int $id): JsonResponse
    {
        $model = $this->typeService->update($this->typeService->find($id), $request->validated());

        return $this->ok(new InstitutionTypeResource($model), 'Institution type updated successfully.');
    }
}
