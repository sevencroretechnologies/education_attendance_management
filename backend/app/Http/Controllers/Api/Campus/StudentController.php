<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\People\StoreStudentRequest;
use App\Http\Requests\People\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\BaseService;
use App\Services\People\StudentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends CrudController
{
    public function __construct(private readonly StudentService $studentService) {}

    protected function service(): BaseService
    {
        return $this->studentService;
    }

    protected function resource(): string
    {
        return StudentResource::class;
    }

    protected function singular(): string
    {
        return 'Student';
    }

    protected function sortable(): array
    {
        return ['id', 'roll_number', 'created_at'];
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'section_id'];
    }

    protected function searchable(): array
    {
        return [];
    }

    protected function listQuery(Request $request): Builder
    {
        $query = $this->studentService->query()->with('user', 'section');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        return $query;
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $model = $this->studentService->create($request->validated());

        return $this->ok(new StudentResource($model->load('user', 'section')), 'Student created successfully.', 201);
    }

    public function update(UpdateStudentRequest $request, int $id): JsonResponse
    {
        $model = $this->studentService->update($this->studentService->find($id), $request->validated());

        return $this->ok(new StudentResource($model->load('user', 'section')), 'Student updated successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->studentService->query()->with('user', 'section')->findOrFail($id);

        return $this->ok(new StudentResource($model), 'Student retrieved successfully.');
    }
}
