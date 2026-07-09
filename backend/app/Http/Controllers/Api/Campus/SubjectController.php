<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Academic\SubjectRequest;
use App\Http\Resources\SubjectResource;
use App\Services\Academic\SubjectService;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends CrudController
{
    public function __construct(private readonly SubjectService $subjectService) {}

    protected function service(): BaseService
    {
        return $this->subjectService;
    }

    protected function resource(): string
    {
        return SubjectResource::class;
    }

    protected function singular(): string
    {
        return 'Subject';
    }

    protected function searchable(): array
    {
        return ['name', 'code'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'code', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'department_id', 'semester_id'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->subjectService->query()->with('department', 'semester');
    }

    public function store(SubjectRequest $request): JsonResponse
    {
        $model = $this->subjectService->create($request->validated());

        return $this->ok(new SubjectResource($model->load('department', 'semester')), 'Subject created successfully.', 201);
    }

    public function update(SubjectRequest $request, int $id): JsonResponse
    {
        $model = $this->subjectService->update($this->subjectService->find($id), $request->validated());

        return $this->ok(new SubjectResource($model->load('department', 'semester')), 'Subject updated successfully.');
    }
}
