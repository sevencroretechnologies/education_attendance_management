<?php

namespace App\Http\Controllers\Api\Campus;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Support\ApiResponse;
use App\Support\QueryPipeline;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::query()->with('student.user', 'session.allocation.subject');

        $paginator = QueryPipeline::for($query, $request)
            ->filter(['status', 'student_id', 'attendance_session_id'])
            ->sort(['id', 'created_at'], '-id')
            ->paginate();

        return ApiResponse::paginated(
            $paginator,
            fn ($m) => (new AttendanceResource($m))->resolve(),
            'Attendance records retrieved successfully.'
        );
    }

    public function show(int $id): JsonResponse
    {
        $record = Attendance::query()->with('student.user', 'session')->findOrFail($id);

        return $this->ok(new AttendanceResource($record), 'Attendance record retrieved successfully.');
    }
}
