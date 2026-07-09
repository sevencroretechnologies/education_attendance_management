<?php

namespace App\Http\Controllers\Api\Faculty;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Attendance\AttendanceSessionRequest;
use App\Http\Requests\Attendance\MarkAttendanceRequest;
use App\Http\Resources\AttendanceSessionResource;
use App\Http\Resources\FacultyAllocationResource;
use App\Models\AttendanceSession;
use App\Models\Faculty;
use App\Models\FacultyAllocation;
use App\Services\Attendance\AttendanceSessionService;
use App\Support\ApiResponse;
use App\Support\QueryPipeline;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Faculty-facing endpoints. Every action is restricted to the authenticated
 * faculty member's own allocations and sessions.
 */
class FacultyPortalController extends BaseController
{
    public function __construct(private readonly AttendanceSessionService $sessionService) {}

    private function faculty(Request $request): Faculty
    {
        $faculty = $request->user()->faculty;
        if ($faculty === null) {
            throw ValidationException::withMessages(['faculty' => ['No faculty profile found.']]);
        }

        return $faculty;
    }

    public function subjects(Request $request): JsonResponse
    {
        $allocations = FacultyAllocation::where('faculty_id', $this->faculty($request)->id)
            ->with('subject', 'section', 'academicYear')
            ->get();

        return $this->ok(FacultyAllocationResource::collection($allocations), 'Assigned subjects retrieved successfully.');
    }

    public function sessions(Request $request): JsonResponse
    {
        $allocationIds = $this->faculty($request)->allocations()->pluck('id');

        $query = AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
            ->with('allocation.subject', 'allocation.section')
            ->withCount('records');

        $paginator = QueryPipeline::for($query, $request)
            ->filter(['status', 'faculty_allocation_id'])
            ->sort(['id', 'session_date'], '-session_date')
            ->paginate();

        return ApiResponse::paginated(
            $paginator,
            fn ($m) => (new AttendanceSessionResource($m))->resolve(),
            'Attendance sessions retrieved successfully.'
        );
    }

    public function storeSession(AttendanceSessionRequest $request): JsonResponse
    {
        $this->assertOwnsAllocation($request, (int) $request->input('faculty_allocation_id'));

        $session = $this->sessionService->create($request->validated());

        return $this->ok(
            new AttendanceSessionResource($session->load('allocation.subject', 'allocation.section')),
            'Attendance session created successfully.',
            201
        );
    }

    public function showSession(Request $request, int $id): JsonResponse
    {
        $session = $this->ownSession($request, $id, ['allocation.subject', 'allocation.section', 'records.student.user']);

        return $this->ok([
            'session' => (new AttendanceSessionResource($session))->resolve(),
            'roster' => $this->sessionService->roster($session),
        ], 'Attendance session retrieved successfully.');
    }

    public function mark(MarkAttendanceRequest $request, int $id): JsonResponse
    {
        $session = $this->ownSession($request, $id);
        $session = $this->sessionService->mark($session, $request->validated()['records']);

        return $this->ok(new AttendanceSessionResource($session), 'Attendance marked successfully.');
    }

    public function close(Request $request, int $id): JsonResponse
    {
        $session = $this->sessionService->close($this->ownSession($request, $id));

        return $this->ok(new AttendanceSessionResource($session), 'Attendance session closed.');
    }

    public function history(Request $request): JsonResponse
    {
        $allocationIds = $this->faculty($request)->allocations()->pluck('id');

        $query = AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
            ->where('status', 'closed')
            ->with('allocation.subject', 'allocation.section')
            ->withCount('records');

        $paginator = QueryPipeline::for($query, $request)
            ->sort(['session_date'], '-session_date')
            ->paginate();

        return ApiResponse::paginated(
            $paginator,
            fn ($m) => (new AttendanceSessionResource($m))->resolve(),
            'Attendance history retrieved successfully.'
        );
    }

    private function assertOwnsAllocation(Request $request, int $allocationId): void
    {
        $owns = $this->faculty($request)->allocations()->whereKey($allocationId)->exists();
        if (! $owns) {
            throw ValidationException::withMessages([
                'faculty_allocation_id' => ['This allocation is not assigned to you.'],
            ]);
        }
    }

    /** @param array<int, string> $with */
    private function ownSession(Request $request, int $id, array $with = []): AttendanceSession
    {
        $allocationIds = $this->faculty($request)->allocations()->pluck('id');

        return AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
            ->with($with)
            ->findOrFail($id);
    }
}
