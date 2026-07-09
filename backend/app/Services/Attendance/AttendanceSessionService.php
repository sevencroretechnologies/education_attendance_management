<?php

namespace App\Services\Attendance;

use App\Enums\AttendanceStatus;
use App\Enums\SessionStatus;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Student;
use App\Services\BaseService;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceSessionService extends BaseService
{
    public function __construct(private readonly TenantContext $tenant) {}

    protected function model(): string
    {
        return AttendanceSession::class;
    }

    /**
     * Bulk mark/update attendance for a session. Every student must belong to
     * the section of the session's allocation. Runs inside a transaction.
     *
     * @param  array<int, array{student_id:int, status:string, remarks?:string}>  $records
     */
    public function mark(AttendanceSession $session, array $records): AttendanceSession
    {
        if ($session->status === SessionStatus::Closed) {
            throw ValidationException::withMessages([
                'session' => ['This attendance session is closed and cannot be modified.'],
            ]);
        }

        $session->loadMissing('allocation');
        $validStudentIds = Student::where('section_id', $session->allocation->section_id)
            ->pluck('id')
            ->all();

        return DB::transaction(function () use ($session, $records, $validStudentIds) {
            foreach ($records as $record) {
                if (! in_array((int) $record['student_id'], $validStudentIds, true)) {
                    throw ValidationException::withMessages([
                        'records' => ["Student {$record['student_id']} does not belong to this class."],
                    ]);
                }

                Attendance::updateOrCreate(
                    [
                        'attendance_session_id' => $session->id,
                        'student_id' => $record['student_id'],
                    ],
                    [
                        'campus_id' => $session->campus_id,
                        'status' => AttendanceStatus::from($record['status']),
                        'remarks' => $record['remarks'] ?? null,
                        'marked_by' => Auth::id(),
                    ]
                );
            }

            return $session->load('records.student.user');
        });
    }

    public function close(AttendanceSession $session): AttendanceSession
    {
        $session->update(['status' => SessionStatus::Closed]);

        return $session->refresh();
    }

    public function reopen(AttendanceSession $session): AttendanceSession
    {
        $session->update(['status' => SessionStatus::Open]);

        return $session->refresh();
    }
}
