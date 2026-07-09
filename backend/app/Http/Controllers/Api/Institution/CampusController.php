<?php

namespace App\Http\Controllers\Api\Institution;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Campus\StoreCampusRequest;
use App\Http\Requests\Campus\UpdateCampusRequest;
use App\Http\Resources\CampusResource;
use App\Models\Campus;
use App\Services\BaseService;
use App\Services\Campus\CampusService;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampusController extends CrudController
{
    public function __construct(
        private readonly CampusService $campusService,
        private readonly TenantContext $tenant,
    ) {}

    protected function service(): BaseService
    {
        return $this->campusService;
    }

    protected function resource(): string
    {
        return CampusResource::class;
    }

    protected function singular(): string
    {
        return 'Campus';
    }

    protected function searchable(): array
    {
        return ['name', 'code', 'email'];
    }

    protected function sortable(): array
    {
        return ['id', 'name', 'code', 'created_at'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->scopeToInstitution($this->campusService->query())->withCount(['faculties', 'students']);
    }

    public function store(StoreCampusRequest $request): JsonResponse
    {
        $model = $this->campusService->create($request->validated());

        return $this->ok(new CampusResource($model), 'Campus created successfully.', 201);
    }

    public function update(UpdateCampusRequest $request, int $id): JsonResponse
    {
        $campus = $this->scopeToInstitution($this->campusService->query())->findOrFail($id);
        $model = $this->campusService->update($campus, $request->validated());

        return $this->ok(new CampusResource($model), 'Campus updated successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $campus = $this->scopeToInstitution($this->campusService->query())
            ->withCount(['faculties', 'students'])->findOrFail($id);

        return $this->ok(new CampusResource($campus), 'Campus retrieved successfully.');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->campusService->delete($this->scopedFind($id));

        return $this->ok(null, 'Campus deleted successfully.');
    }

    public function restore(int $id): JsonResponse
    {
        $campus = $this->scopeToInstitution($this->campusService->query()->withTrashed())->findOrFail($id);
        $campus->restore();

        return $this->ok(new CampusResource($campus), 'Campus restored successfully.');
    }

    public function forceDelete(int $id): JsonResponse
    {
        $campus = $this->scopeToInstitution($this->campusService->query()->withTrashed())->findOrFail($id);
        $campus->forceDelete();

        return $this->ok(null, 'Campus permanently deleted.');
    }

    public function activate(int $id): JsonResponse
    {
        $model = $this->campusService->setStatus($this->scopedFind($id), true);

        return $this->ok(new CampusResource($model), 'Campus activated successfully.');
    }

    public function deactivate(int $id): JsonResponse
    {
        $model = $this->campusService->setStatus($this->scopedFind($id), false);

        return $this->ok(new CampusResource($model), 'Campus deactivated successfully.');
    }

    private function scopedFind(int $id): Campus
    {
        return $this->scopeToInstitution($this->campusService->query())->findOrFail($id);
    }

    private function scopeToInstitution(Builder $query): Builder
    {
        return $query->where('institution_id', $this->tenant->institutionId());
    }
}
