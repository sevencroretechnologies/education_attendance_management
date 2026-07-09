<?php

namespace App\Http\Controllers\Api\Student;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\AttendanceResource;
use App\Http\Resources\StudentResource;
use App\Models\Attendance;
use App\Models\Student;
use App\Support\ApiResponse;
use App\Support\QueryPipeline;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Student-facing endpoints. Every action is restricted to the authenticated
 * student's own records.
 */
class StudentPortalController extends BaseController
{
    private function student(Request $request): Student
    {
        $student = $request->user()->student;
        if ($student === null) {
            throw ValidationException::withMessages(['student' => ['No student profile found.']]);
        }

        return $student;
    }

    public function profile(Request $request): JsonResponse
    {
        $student = $this->student($request)->load('user', 'section.semester.department');

        return $this->ok(new StudentResource($student), 'Profile retrieved successfully.');
    }

    public function academicInfo(Request $request): JsonResponse
    {
        $student = $this->student($request)->load('section.semester.department', 'section.semester.academicYear');
        $section = $student->section;

        return $this->ok([
            'section' => $section?->name,
            'semester' => $section?->semester?->name,
            'department' => $section?->semester?->department?->name,
            'academic_year' => $section?->semester?->academicYear?->name,
            'roll_number' => $student->roll_number,
            'admission_number' => $student->admission_number,
        ], 'Academic information retrieved successfully.');
    }

    public function attendance(Request $request): JsonResponse
    {
        $query = Attendance::where('student_id', $this->student($request)->id)
            ->with('session.allocation.subject');

        $paginator = QueryPipeline::for($query, $request)
            ->filter(['status'])
            ->sort(['id', 'created_at'], '-id')
            ->paginate();

        return ApiResponse::paginated(
            $paginator,
            fn ($m) => (new AttendanceResource($m))->resolve(),
            'Attendance records retrieved successfully.'
        );
    }

    public function percentage(Request $request): JsonResponse
    {
        $studentId = $this->student($request)->id;
        $records = Attendance::where('student_id', $studentId);
        $total = (clone $records)->count();
        $present = (clone $records)->whereIn('status', [
            AttendanceStatus::Present->value,
            AttendanceStatus::Late->value,
            AttendanceStatus::Excused->value,
        ])->count();

        return $this->ok([
            'total_sessions' => $total,
            'attended_sessions' => $present,
            'attendance_percentage' => $total > 0 ? round($present / $total * 100, 2) : 0,
        ], 'Attendance percentage retrieved successfully.');
    }

    public function reports(Request $request): JsonResponse
    {
        $studentId = $this->student($request)->id;

        $bySubject = Attendance::where('attendance.student_id', $studentId)
            ->join('attendance_sessions', 'attendance.attendance_session_id', '=', 'attendance_sessions.id')
            ->join('faculty_allocations', 'attendance_sessions.faculty_allocation_id', '=', 'faculty_allocations.id')
            ->join('subjects', 'faculty_allocations.subject_id', '=', 'subjects.id')
            ->selectRaw('subjects.name as subject, COUNT(*) as total, '
                ."SUM(CASE WHEN attendance.status IN ('present','late','excused') THEN 1 ELSE 0 END) as attended")
            ->groupBy('subjects.name')
            ->get()
            ->map(fn ($r) => [
                'subject' => $r->subject,
                'total' => (int) $r->total,
                'attended' => (int) $r->attended,
                'percentage' => $r->total > 0 ? round($r->attended / $r->total * 100, 2) : 0,
            ]);

        return $this->ok(['by_subject' => $bySubject], 'Report retrieved successfully.');
    }
}
