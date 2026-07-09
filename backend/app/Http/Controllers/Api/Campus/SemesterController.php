<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Academic\SemesterRequest;
use App\Http\Resources\SemesterResource;
use App\Services\Academic\SemesterService;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SemesterController extends CrudController
{
    public function __construct(private readonly SemesterService $semesterService) {}

    protected function service(): BaseService
    {
        return $this->semesterService;
    }

    protected function resource(): string
    {
        return SemesterResource::class;
    }

    protected function singular(): string
    {
        return 'Semester';
    }

    protected function searchable(): array
    {
        return ['name'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'number', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'department_id', 'academic_year_id'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->semesterService->query()->with('department', 'academicYear');
    }

    public function store(SemesterRequest $request): JsonResponse
    {
        $model = $this->semesterService->create($request->validated());

        return $this->ok(new SemesterResource($model->load('department', 'academicYear')), 'Semester created successfully.', 201);
    }

    public function update(SemesterRequest $request, int $id): JsonResponse
    {
        $model = $this->semesterService->update($this->semesterService->find($id), $request->validated());

        return $this->ok(new SemesterResource($model->load('department', 'academicYear')), 'Semester updated successfully.');
    }
}
