<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Academic\SectionRequest;
use App\Http\Resources\SectionResource;
use App\Services\Academic\SectionService;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionController extends CrudController
{
    public function __construct(private readonly SectionService $sectionService) {}

    protected function service(): BaseService
    {
        return $this->sectionService;
    }

    protected function resource(): string
    {
        return SectionResource::class;
    }

    protected function singular(): string
    {
        return 'Section';
    }

    protected function searchable(): array
    {
        return ['name'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'semester_id'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->sectionService->query()->with('semester')->withCount('students');
    }

    public function store(SectionRequest $request): JsonResponse
    {
        $model = $this->sectionService->create($request->validated());

        return $this->ok(new SectionResource($model->load('semester')), 'Section created successfully.', 201);
    }

    public function update(SectionRequest $request, int $id): JsonResponse
    {
        $model = $this->sectionService->update($this->sectionService->find($id), $request->validated());

        return $this->ok(new SectionResource($model->load('semester')), 'Section updated successfully.');
    }
}
