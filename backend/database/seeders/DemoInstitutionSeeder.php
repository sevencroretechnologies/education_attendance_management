<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\Role;
use App\Enums\SessionStatus;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Campus;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\FacultyAllocation;
use App\Models\Institution;
use App\Models\InstitutionType;
use App\Models\Section;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoInstitutionSeeder extends Seeder
{
    public function run(): void
    {
        $type = InstitutionType::updateOrCreate(
            ['slug' => 'society'],
            ['name' => 'Society', 'status' => true]
        );

        $institution = Institution::updateOrCreate(
            ['code' => 'KLE'],
            [
                'institution_type_id' => $type->id,
                'name' => 'KLE Society',
                'email' => 'admin@kle.test',
                'status' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'institution@erp.test'],
            [
                'institution_id' => $institution->id,
                'role' => Role::InstitutionAdmin,
                'name' => 'KLE Institution Admin',
                'password' => 'Password123!',
                'status' => true,
            ]
        );

        $campus = Campus::updateOrCreate(
            ['institution_id' => $institution->id, 'code' => 'ENGG'],
            ['name' => 'KLE Engineering College', 'email' => 'engg@kle.test', 'status' => true]
        );

        User::updateOrCreate(
            ['email' => 'campus@erp.test'],
            [
                'institution_id' => $institution->id,
                'campus_id' => $campus->id,
                'role' => Role::CampusAdmin,
                'name' => 'Engineering Campus Admin',
                'password' => 'Password123!',
                'status' => true,
            ]
        );

        $year = AcademicYear::updateOrCreate(
            ['campus_id' => $campus->id, 'name' => '2025-2026'],
            ['start_date' => '2025-06-01', 'end_date' => '2026-05-31', 'is_current' => true, 'status' => true]
        );

        $department = Department::updateOrCreate(
            ['campus_id' => $campus->id, 'code' => 'CSE'],
            ['name' => 'Computer Science & Engineering', 'status' => true]
        );

        $semester = Semester::updateOrCreate(
            ['campus_id' => $campus->id, 'department_id' => $department->id, 'academic_year_id' => $year->id, 'number' => 1],
            ['name' => 'Semester 1', 'status' => true]
        );

        $section = Section::updateOrCreate(
            ['semester_id' => $semester->id, 'name' => 'A'],
            ['campus_id' => $campus->id, 'capacity' => 60, 'status' => true]
        );

        $subject = Subject::updateOrCreate(
            ['campus_id' => $campus->id, 'code' => 'CS101'],
            ['department_id' => $department->id, 'semester_id' => $semester->id, 'name' => 'Programming Fundamentals', 'credits' => 4, 'status' => true]
        );

        $facultyUser = User::updateOrCreate(
            ['email' => 'faculty@erp.test'],
            [
                'institution_id' => $institution->id,
                'campus_id' => $campus->id,
                'role' => Role::Faculty,
                'name' => 'Dr. Faculty Member',
                'password' => 'Password123!',
                'status' => true,
            ]
        );

        $faculty = Faculty::updateOrCreate(
            ['user_id' => $facultyUser->id],
            [
                'campus_id' => $campus->id,
                'department_id' => $department->id,
                'employee_code' => 'EMP001',
                'designation' => 'Assistant Professor',
                'status' => true,
            ]
        );

        $students = [];
        foreach (range(1, 3) as $i) {
            $studentUser = User::updateOrCreate(
                ['email' => "student{$i}@erp.test"],
                [
                    'institution_id' => $institution->id,
                    'campus_id' => $campus->id,
                    'role' => Role::Student,
                    'name' => "Student {$i}",
                    'password' => 'Password123!',
                    'status' => true,
                ]
            );

            $students[] = Student::updateOrCreate(
                ['user_id' => $studentUser->id],
                [
                    'campus_id' => $campus->id,
                    'section_id' => $section->id,
                    'roll_number' => "CS10{$i}",
                    'status' => true,
                ]
            );
        }

        $allocation = FacultyAllocation::updateOrCreate(
            [
                'faculty_id' => $faculty->id,
                'subject_id' => $subject->id,
                'section_id' => $section->id,
                'academic_year_id' => $year->id,
            ],
            ['campus_id' => $campus->id, 'status' => true]
        );

        $session = AttendanceSession::updateOrCreate(
            [
                'faculty_allocation_id' => $allocation->id,
                'session_date' => now()->toDateString(),
                'start_time' => '09:00',
            ],
            [
                'campus_id' => $campus->id,
                'end_time' => '10:00',
                'topic' => 'Introduction',
                'status' => SessionStatus::Open,
            ]
        );

        foreach ($students as $index => $student) {
            Attendance::updateOrCreate(
                ['attendance_session_id' => $session->id, 'student_id' => $student->id],
                [
                    'campus_id' => $campus->id,
                    'status' => $index === 0 ? AttendanceStatus::Absent : AttendanceStatus::Present,
                ]
            );
        }
    }
}
