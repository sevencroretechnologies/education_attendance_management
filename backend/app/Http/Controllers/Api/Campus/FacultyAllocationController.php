<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Attendance\FacultyAllocationRequest;
use App\Http\Resources\FacultyAllocationResource;
use App\Services\Attendance\FacultyAllocationService;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyAllocationController extends CrudController
{
    public function __construct(private readonly FacultyAllocationService $allocationService) {}

    protected function service(): BaseService
    {
        return $this->allocationService;
    }

    protected function resource(): string
    {
        return FacultyAllocationResource::class;
    }

    protected function singular(): string
    {
        return 'Faculty allocation';
    }

    protected function sortable(): array
    {
        return ['id', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'faculty_id', 'subject_id', 'section_id', 'academic_year_id'];
    }

    protected function relations(): array
    {
        return ['faculty.user', 'subject', 'section', 'academicYear'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->allocationService->query()->with($this->relations());
    }

    public function store(FacultyAllocationRequest $request): JsonResponse
    {
        $model = $this->allocationService->create($request->validated());

        return $this->ok(new FacultyAllocationResource($model->load($this->relations())), 'Faculty allocation created successfully.', 201);
    }

    public function update(FacultyAllocationRequest $request, int $id): JsonResponse
    {
        $model = $this->allocationService->update($this->allocationService->find($id), $request->validated());

        return $this->ok(new FacultyAllocationResource($model->load($this->relations())), 'Faculty allocation updated successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->allocationService->query()->with($this->relations())->findOrFail($id);

        return $this->ok(new FacultyAllocationResource($model), 'Faculty allocation retrieved successfully.');
    }
}
