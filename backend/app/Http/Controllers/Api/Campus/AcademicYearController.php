<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Academic\AcademicYearRequest;
use App\Http\Resources\AcademicYearResource;
use App\Services\Academic\AcademicYearService;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;

class AcademicYearController extends CrudController
{
    public function __construct(private readonly AcademicYearService $yearService) {}

    protected function service(): BaseService
    {
        return $this->yearService;
    }

    protected function resource(): string
    {
        return AcademicYearResource::class;
    }

    protected function singular(): string
    {
        return 'Academic year';
    }

    protected function searchable(): array
    {
        return ['name'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'start_date', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'is_current'];
    }

    public function store(AcademicYearRequest $request): JsonResponse
    {
        $model = $this->yearService->create($request->validated());

        return $this->ok(new AcademicYearResource($model), 'Academic year created successfully.', 201);
    }

    public function update(AcademicYearRequest $request, int $id): JsonResponse
    {
        $model = $this->yearService->update($this->yearService->find($id), $request->validated());

        return $this->ok(new AcademicYearResource($model), 'Academic year updated successfully.');
    }
}
