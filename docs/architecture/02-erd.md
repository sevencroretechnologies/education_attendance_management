# 2. Entity Relationship Diagram (ERD)

## 2.1 Cardinality Summary

```
institution_types (1) ──< institutions (M)
institutions      (1) ──< campuses (M)
institutions      (1) ──< users (M)          # institution_admin scope
campuses          (1) ──< users (M)          # campus_admin / faculty / student scope
campuses          (1) ──< academic_years (M)
campuses          (1) ──< departments (M)
departments       (1) ──< semesters (M)
semesters         (1) ──< sections (M)
departments       (1) ──< subjects (M)
semesters         (1) ──< subjects (M)
users             (1) ──1 faculties (1)       # faculty profile
users             (1) ──1 students (1)        # student profile
sections          (1) ──< students (M)
faculties         (1) ──< faculty_allocations (M)
subjects          (1) ──< faculty_allocations (M)
sections          (1) ──< faculty_allocations (M)
faculty_allocations (1) ──< attendance_sessions (M)
attendance_sessions (1) ──< attendance (M)
students          (1) ──< attendance (M)
```

## 2.2 Mermaid ERD

```mermaid
erDiagram
    INSTITUTION_TYPES ||--o{ INSTITUTIONS : classifies
    INSTITUTIONS ||--o{ CAMPUSES : owns
    INSTITUTIONS ||--o{ USERS : "has admins"
    CAMPUSES ||--o{ USERS : "has admins/faculty/students"
    CAMPUSES ||--o{ ACADEMIC_YEARS : defines
    CAMPUSES ||--o{ DEPARTMENTS : has
    DEPARTMENTS ||--o{ SEMESTERS : contains
    SEMESTERS ||--o{ SECTIONS : contains
    DEPARTMENTS ||--o{ SUBJECTS : offers
    SEMESTERS ||--o{ SUBJECTS : "scheduled in"
    ACADEMIC_YEARS ||--o{ SEMESTERS : "spans"
    USERS ||--|| FACULTIES : "profile"
    USERS ||--|| STUDENTS : "profile"
    SECTIONS ||--o{ STUDENTS : enrolls
    FACULTIES ||--o{ FACULTY_ALLOCATIONS : "assigned"
    SUBJECTS ||--o{ FACULTY_ALLOCATIONS : "taught in"
    SECTIONS ||--o{ FACULTY_ALLOCATIONS : "for"
    FACULTY_ALLOCATIONS ||--o{ ATTENDANCE_SESSIONS : "generates"
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE : "records"
    STUDENTS ||--o{ ATTENDANCE : "marked in"

    INSTITUTION_TYPES {
        bigint id PK
        string name
        string slug
        boolean status
    }
    INSTITUTIONS {
        bigint id PK
        bigint institution_type_id FK
        string name
        string code
        string email
        boolean status
    }
    CAMPUSES {
        bigint id PK
        bigint institution_id FK
        string name
        string code
        boolean status
    }
    USERS {
        bigint id PK
        bigint institution_id FK "nullable"
        bigint campus_id FK "nullable"
        enum role
        string name
        string email
        string password
        boolean status
    }
    ACADEMIC_YEARS {
        bigint id PK
        bigint campus_id FK
        string name
        date start_date
        date end_date
        boolean is_current
    }
    DEPARTMENTS {
        bigint id PK
        bigint campus_id FK
        string name
        string code
    }
    SEMESTERS {
        bigint id PK
        bigint department_id FK
        bigint academic_year_id FK
        string name
        int number
    }
    SECTIONS {
        bigint id PK
        bigint semester_id FK
        string name
    }
    SUBJECTS {
        bigint id PK
        bigint department_id FK
        bigint semester_id FK
        string name
        string code
        int credits
    }
    FACULTIES {
        bigint id PK
        bigint user_id FK
        bigint campus_id FK
        bigint department_id FK
        string employee_code
    }
    STUDENTS {
        bigint id PK
        bigint user_id FK
        bigint campus_id FK
        bigint section_id FK
        string roll_number
    }
    FACULTY_ALLOCATIONS {
        bigint id PK
        bigint campus_id FK
        bigint faculty_id FK
        bigint subject_id FK
        bigint section_id FK
        bigint academic_year_id FK
    }
    ATTENDANCE_SESSIONS {
        bigint id PK
        bigint campus_id FK
        bigint faculty_allocation_id FK
        date session_date
        time start_time
        time end_time
        enum status
    }
    ATTENDANCE {
        bigint id PK
        bigint attendance_session_id FK
        bigint student_id FK
        enum status
    }
```

## 2.3 Notes

- Every academic entity carries a **`campus_id`** (directly or via a denormalized column)
  to make tenant scoping cheap and index-friendly, even where it is derivable via joins.
- `users.institution_id` is set for `institution_admin`; `users.campus_id` is set for
  `campus_admin`, `faculty`, `student`. `super_admin` has both `NULL`.
- `faculties` and `students` are **profile** tables 1:1 with a `users` row (the login identity).
- All tables (except pure pivots, if any) include `deleted_at` (soft deletes), `created_at`,
  `updated_at`, and audit columns.
