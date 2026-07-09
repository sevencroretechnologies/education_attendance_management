# 3. Database Schema

MySQL 8, InnoDB, `utf8mb4`. All tables include `created_at`, `updated_at`, and
`deleted_at` (soft deletes) unless noted. Audit columns `created_by` / `updated_by`
(nullable FK → users.id) are added to all academic tables.

Conventions:
- PK: `id BIGINT UNSIGNED AUTO_INCREMENT`.
- FK: `<name>_id BIGINT UNSIGNED`, `ON DELETE RESTRICT` (soft deletes handle removal).
- `status` columns are `TINYINT(1)` (1 = active, 0 = inactive) unless enum specified.
- Indexes on every FK and on `(campus_id, deleted_at)` for tenant-scoped tables.

---

## 3.1 institution_types
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| name | VARCHAR(150) | e.g. "Society", "University", "School Group" |
| slug | VARCHAR(160) UNIQUE | |
| description | TEXT NULL | |
| status | TINYINT(1) default 1 | |
| created_by / updated_by | BIGINT NULL FK→users | |

## 3.2 institutions
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| institution_type_id | BIGINT FK→institution_types | |
| name | VARCHAR(200) | |
| code | VARCHAR(50) UNIQUE | |
| email | VARCHAR(191) | |
| phone | VARCHAR(20) NULL | |
| address | TEXT NULL | |
| logo_path | VARCHAR(255) NULL | |
| status | TINYINT(1) default 1 | activate/deactivate |
| created_by / updated_by | BIGINT NULL | |

Indexes: `institution_type_id`, `status`.

## 3.3 campuses
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| institution_id | BIGINT FK→institutions | |
| name | VARCHAR(200) | |
| code | VARCHAR(50) | UNIQUE per institution: `(institution_id, code)` |
| email | VARCHAR(191) NULL | |
| phone | VARCHAR(20) NULL | |
| address | TEXT NULL | |
| status | TINYINT(1) default 1 | |
| created_by / updated_by | BIGINT NULL | |

Indexes: `(institution_id, status)`, unique `(institution_id, code)`.

## 3.4 users
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| institution_id | BIGINT NULL FK→institutions | set for institution_admin |
| campus_id | BIGINT NULL FK→campuses | set for campus_admin/faculty/student |
| role | ENUM('super_admin','institution_admin','campus_admin','faculty','student') | |
| name | VARCHAR(150) | |
| email | VARCHAR(191) UNIQUE | |
| email_verified_at | TIMESTAMP NULL | |
| password | VARCHAR(255) | bcrypt |
| status | TINYINT(1) default 1 | |
| remember_token | VARCHAR(100) NULL | |
| created_by / updated_by | BIGINT NULL | |
| deleted_at / timestamps | | soft deletes |

Indexes: `role`, `(institution_id)`, `(campus_id)`, unique `email`.

## 3.5 academic_years
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | |
| name | VARCHAR(50) | e.g. "2025-2026" |
| start_date | DATE | |
| end_date | DATE | |
| is_current | TINYINT(1) default 0 | |
| status | TINYINT(1) default 1 | |

Indexes: `(campus_id, is_current)`, unique `(campus_id, name)`.

## 3.6 departments
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | |
| name | VARCHAR(150) | |
| code | VARCHAR(30) | unique `(campus_id, code)` |
| status | TINYINT(1) default 1 | |

## 3.7 semesters
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | denormalized for scoping |
| department_id | BIGINT FK→departments | |
| academic_year_id | BIGINT FK→academic_years | |
| name | VARCHAR(50) | e.g. "Semester 1" |
| number | TINYINT | 1..N |
| status | TINYINT(1) default 1 | |

Indexes: `(campus_id)`, `(department_id, academic_year_id)`.

## 3.8 sections
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | denormalized |
| semester_id | BIGINT FK→semesters | |
| name | VARCHAR(50) | e.g. "A", "B" |
| capacity | INT NULL | |
| status | TINYINT(1) default 1 | |

Indexes: `(semester_id)`, unique `(semester_id, name)`.

## 3.9 subjects
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | denormalized |
| department_id | BIGINT FK→departments | |
| semester_id | BIGINT FK→semesters | |
| name | VARCHAR(150) | |
| code | VARCHAR(30) | unique `(campus_id, code)` |
| credits | TINYINT NULL | |
| status | TINYINT(1) default 1 | |

## 3.10 faculties
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| user_id | BIGINT FK→users UNIQUE | login identity |
| campus_id | BIGINT FK→campuses | |
| department_id | BIGINT NULL FK→departments | |
| employee_code | VARCHAR(50) | unique `(campus_id, employee_code)` |
| phone | VARCHAR(20) NULL | |
| designation | VARCHAR(100) NULL | |
| status | TINYINT(1) default 1 | |

## 3.11 students
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| user_id | BIGINT FK→users UNIQUE | login identity |
| campus_id | BIGINT FK→campuses | |
| section_id | BIGINT FK→sections | |
| roll_number | VARCHAR(50) | unique `(campus_id, roll_number)` |
| admission_number | VARCHAR(50) NULL | |
| phone | VARCHAR(20) NULL | |
| guardian_name | VARCHAR(150) NULL | |
| status | TINYINT(1) default 1 | |

Indexes: `(campus_id, section_id)`.

## 3.12 faculty_allocations
Assigns a faculty to teach a subject to a section for an academic year.
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | |
| faculty_id | BIGINT FK→faculties | |
| subject_id | BIGINT FK→subjects | |
| section_id | BIGINT FK→sections | |
| academic_year_id | BIGINT FK→academic_years | |
| status | TINYINT(1) default 1 | |

Unique: `(faculty_id, subject_id, section_id, academic_year_id)`.
Indexes: `(campus_id)`, `(faculty_id)`, `(section_id)`.

## 3.13 attendance_sessions
A single class meeting for a faculty_allocation.
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | |
| faculty_allocation_id | BIGINT FK→faculty_allocations | |
| session_date | DATE | |
| start_time | TIME NULL | |
| end_time | TIME NULL | |
| topic | VARCHAR(200) NULL | |
| status | ENUM('draft','open','closed') default 'open' | |
| created_by | BIGINT FK→users | faculty who opened it |

Unique: `(faculty_allocation_id, session_date, start_time)`.
Indexes: `(campus_id, session_date)`.

## 3.14 attendance
One row per student per session.
| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT PK | |
| campus_id | BIGINT FK→campuses | denormalized |
| attendance_session_id | BIGINT FK→attendance_sessions | |
| student_id | BIGINT FK→students | |
| status | ENUM('present','absent','late','excused') | |
| remarks | VARCHAR(255) NULL | |
| marked_by | BIGINT FK→users | |

Unique: `(attendance_session_id, student_id)`.
Indexes: `(campus_id)`, `(student_id, status)`.

---

## 3.15 Auth / Sanctum tables
Standard Laravel tables retained: `personal_access_tokens` (Sanctum),
`password_reset_tokens`, `jobs`/`failed_jobs` (queues for email), `cache`.

## 3.16 Referential Integrity Rules
- All FKs `ON DELETE RESTRICT` — deletion is soft (`deleted_at`); permanent delete is an
  explicit admin action guarded by policy and executed inside a transaction that also
  cascades to children (or blocks if children exist, per module rules).
- `campus_id` denormalized onto deep tables so a single global scope filters the whole tree.
