<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Academic\DepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Services\Academic\DepartmentService;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends CrudController
{
    public function __construct(private readonly DepartmentService $departmentService) {}

    protected function service(): BaseService
    {
        return $this->departmentService;
    }

    protected function resource(): string
    {
        return DepartmentResource::class;
    }

    protected function singular(): string
    {
        return 'Department';
    }

    protected function searchable(): array
    {
        return ['name', 'code'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'code', 'created_at'];
    }

    public function store(DepartmentRequest $request): JsonResponse
    {
        $model = $this->departmentService->create($request->validated());

        return $this->ok(new DepartmentResource($model), 'Department created successfully.', 201);
    }

    public function update(DepartmentRequest $request, int $id): JsonResponse
    {
        $model = $this->departmentService->update($this->departmentService->find($id), $request->validated());

        return $this->ok(new DepartmentResource($model), 'Department updated successfully.');
    }
}
