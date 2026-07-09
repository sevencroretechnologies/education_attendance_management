<?php

namespace App\Services\Dashboard;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\FacultyAllocation;
use App\Models\Institution;
use App\Models\InstitutionType;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function superAdmin(): array
    {
        return [
            'total_institutions' => Institution::count(),
            'active_institutions' => Institution::where('status', true)->count(),
            'inactive_institutions' => Institution::where('status', false)->count(),
            'total_institution_types' => InstitutionType::count(),
            'institution_types' => InstitutionType::withCount('institutions')->get()
                ->map(fn ($t) => ['id' => $t->id, 'name' => $t->name, 'institutions_count' => $t->institutions_count]),
            'recent_institutions' => Institution::latest()->take(5)->get()
                ->map(fn ($i) => ['id' => $i->id, 'name' => $i->name, 'status' => (bool) $i->status]),
        ];
    }

    public function institution(Institution $institution): array
    {
        $campusIds = $institution->campuses()->pluck('id');

        return [
            'institution' => ['id' => $institution->id, 'name' => $institution->name, 'code' => $institution->code],
            'campus_count' => $campusIds->count(),
            'active_campus_count' => $institution->campuses()->where('status', true)->count(),
            'faculty_count' => Faculty::whereIn('campus_id', $campusIds)->count(),
            'student_count' => Student::whereIn('campus_id', $campusIds)->count(),
            'attendance_summary' => $this->attendanceSummary(Attendance::whereIn('campus_id', $campusIds)),
            'campuses' => $institution->campuses()->withCount(['faculties', 'students'])->get()
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'status' => (bool) $c->status,
                    'faculties_count' => $c->faculties_count,
                    'students_count' => $c->students_count,
                ]),
        ];
    }

    public function campus(int $campusId): array
    {
        $today = Carbon::today()->toDateString();
        $todaySessions = AttendanceSession::where('campus_id', $campusId)
            ->whereDate('session_date', $today);

        return [
            'faculty_count' => Faculty::where('campus_id', $campusId)->count(),
            'student_count' => Student::where('campus_id', $campusId)->count(),
            'department_count' => Department::where('campus_id', $campusId)->count(),
            'class_count' => Section::where('campus_id', $campusId)->count(),
            'subject_count' => Subject::where('campus_id', $campusId)->count(),
            'today_sessions_count' => (clone $todaySessions)->count(),
            'today_attendance' => $this->attendanceSummary(
                Attendance::where('campus_id', $campusId)->whereHas('session', fn ($q) => $q->whereDate('session_date', $today))
            ),
            'attendance_statistics' => $this->attendanceSummary(Attendance::where('campus_id', $campusId)),
            'recent_sessions' => AttendanceSession::where('campus_id', $campusId)
                ->with('allocation.subject', 'allocation.section')
                ->latest('session_date')->take(5)->get()
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'session_date' => $s->session_date?->toDateString(),
                    'subject' => $s->allocation?->subject?->name,
                    'section' => $s->allocation?->section?->name,
                    'status' => $s->status->value,
                ]),
        ];
    }

    public function faculty(Faculty $faculty): array
    {
        $today = Carbon::today()->toDateString();
        $allocationIds = $faculty->allocations()->pluck('id');

        return [
            'assigned_subjects_count' => $faculty->allocations()->count(),
            'assigned_subjects' => FacultyAllocation::where('faculty_id', $faculty->id)
                ->with('subject', 'section')->get()
                ->map(fn ($a) => [
                    'allocation_id' => $a->id,
                    'subject' => $a->subject?->name,
                    'section' => $a->section?->name,
                ]),
            'today_classes' => AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
                ->whereDate('session_date', $today)->count(),
            'attendance_pending' => AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
                ->where('status', 'open')->count(),
            'recent_sessions' => AttendanceSession::whereIn('faculty_allocation_id', $allocationIds)
                ->with('allocation.subject', 'allocation.section')
                ->latest('session_date')->take(5)->get()
                ->map(fn ($s) => [
                    'id' => $s->id,
                    'session_date' => $s->session_date?->toDateString(),
                    'subject' => $s->allocation?->subject?->name,
                    'status' => $s->status->value,
                ]),
        ];
    }

    public function student(Student $student): array
    {
        $records = Attendance::where('student_id', $student->id);
        $total = (clone $records)->count();
        $present = (clone $records)->whereIn('status', [
            AttendanceStatus::Present->value,
            AttendanceStatus::Late->value,
            AttendanceStatus::Excused->value,
        ])->count();

        return [
            'attendance_percentage' => $total > 0 ? round($present / $total * 100, 2) : 0,
            'total_sessions' => $total,
            'attended_sessions' => $present,
            'section' => $student->section?->name,
            'summary' => $this->attendanceSummary(Attendance::where('student_id', $student->id)),
        ];
    }

    /** @param Builder $query */
    private function attendanceSummary($query): array
    {
        $rows = (clone $query)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'present' => (int) ($rows[AttendanceStatus::Present->value] ?? 0),
            'absent' => (int) ($rows[AttendanceStatus::Absent->value] ?? 0),
            'late' => (int) ($rows[AttendanceStatus::Late->value] ?? 0),
            'excused' => (int) ($rows[AttendanceStatus::Excused->value] ?? 0),
        ];
    }
}
