<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\CrudController;
use App\Http\Requests\Attendance\AttendanceSessionRequest;
use App\Http\Requests\Attendance\MarkAttendanceRequest;
use App\Http\Resources\AttendanceSessionResource;
use App\Services\Attendance\AttendanceSessionService;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceSessionController extends CrudController
{
    public function __construct(protected readonly AttendanceSessionService $sessionService) {}

    protected function service(): BaseService
    {
        return $this->sessionService;
    }

    protected function resource(): string
    {
        return AttendanceSessionResource::class;
    }

    protected function singular(): string
    {
        return 'Attendance session';
    }

    protected function sortable(): array
    {
        return ['id', 'session_date', 'created_at'];
    }

    protected function defaultSort(): string
    {
        return '-session_date';
    }

    protected function filterable(): array
    {
        return ['status', 'campus_id', 'faculty_allocation_id'];
    }

    protected function searchable(): array
    {
        return ['topic'];
    }

    protected function relations(): array
    {
        return ['allocation.subject', 'allocation.section', 'allocation.faculty.user'];
    }

    protected function listQuery(Request $request): Builder
    {
        return $this->sessionService->query()->with($this->relations())->withCount('records');
    }

    public function store(AttendanceSessionRequest $request): JsonResponse
    {
        $model = $this->sessionService->create($request->validated());

        return $this->ok(new AttendanceSessionResource($model->load($this->relations())), 'Attendance session created successfully.', 201);
    }

    public function update(AttendanceSessionRequest $request, int $id): JsonResponse
    {
        $model = $this->sessionService->update($this->sessionService->find($id), $request->validated());

        return $this->ok(new AttendanceSessionResource($model->load($this->relations())), 'Attendance session updated successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $model = $this->sessionService->query()
            ->with([...$this->relations(), 'records.student.user'])
            ->findOrFail($id);

        return $this->ok([
            'session' => (new AttendanceSessionResource($model))->resolve(),
            'roster' => $this->sessionService->roster($model),
        ], 'Attendance session retrieved successfully.');
    }

    public function mark(MarkAttendanceRequest $request, int $id): JsonResponse
    {
        $session = $this->sessionService->find($id);
        $session = $this->sessionService->mark($session, $request->validated()['records']);

        return $this->ok(new AttendanceSessionResource($session), 'Attendance marked successfully.');
    }

    public function close(int $id): JsonResponse
    {
        $session = $this->sessionService->close($this->sessionService->find($id));

        return $this->ok(new AttendanceSessionResource($session->load($this->relations())), 'Attendance session closed.');
    }

    public function reopen(int $id): JsonResponse
    {
        $session = $this->sessionService->reopen($this->sessionService->find($id));

        return $this->ok(new AttendanceSessionResource($session->load($this->relations())), 'Attendance session reopened.');
    }
}
