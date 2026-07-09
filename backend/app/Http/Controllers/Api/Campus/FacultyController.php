<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\People\StoreFacultyRequest;
use App\Http\Requests\People\UpdateFacultyRequest;
use App\Http\Resources\FacultyResource;
use App\Services\BaseService;
use App\Services\People\FacultyService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyController extends CrudController
{
    public function __construct(private readonly FacultyService $facultyService) {}

    protected function service(): BaseService
    {
        return $this->facultyService;
    }

    protected function resource(): string
    {
        return FacultyResource::class;
    }

    protected function singular(): string
    {
        return 'Faculty';
    }

    protected function sortable(): array
    {
        return ['id', 'employee_code', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'department_id'];
    }

    protected function listQuery(Request $request): Builder
    {
        $query = $this->facultyService->query()->with('user', 'department');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        return $query;
    }

    protected function searchable(): array
    {
        return [];
    }

    public function store(StoreFacultyRequest $request): JsonResponse
    {
        $model = $this->facultyService->create($request->validated());

        return $this->ok(new FacultyResource($model->load('user', 'department')), 'Faculty created successfully.', 201);
    }

    public function update(UpdateFacultyRequest $request, int $id): JsonResponse
    {
        $model = $this->facultyService->update($this->facultyService->find($id), $request->validated());

        return $this->ok(new FacultyResource($model->load('user', 'department')), 'Faculty updated successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->facultyService->query()->with('user', 'department')->findOrFail($id);

        return $this->ok(new FacultyResource($model), 'Faculty retrieved successfully.');
    }
}
