# 4. Folder Structure

Monorepo with two apps: `backend/` (Laravel 11) and `frontend/` (React + Vite).

```
education_attendance_management/
├── docs/architecture/          # this design documentation
├── backend/                    # Laravel 11 API
└── frontend/                   # React SPA
```

## 4.1 Backend (Laravel 11)

```
backend/
├── app/
│   ├── Console/
│   ├── Enums/
│   │   ├── Role.php
│   │   ├── UserStatus.php
│   │   ├── AttendanceStatus.php
│   │   └── SessionStatus.php
│   ├── Exceptions/
│   │   └── Handler.php                 # → standardized JSON envelope
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── Auth/               # Login, Logout, Profile, Password
│   │   │       ├── SuperAdmin/         # InstitutionType, Institution, Dashboard
│   │   │       ├── Institution/        # Campus, Dashboard, reports
│   │   │       ├── Campus/             # AcademicYear, Department, Semester,
│   │   │       │                       # Section, Subject, Faculty, Student,
│   │   │       │                       # FacultyAllocation, AttendanceSession,
│   │   │       │                       # Attendance, Dashboard
│   │   │       ├── Faculty/            # Dashboard, Sessions, Attendance
│   │   │       └── Student/            # Dashboard, Attendance
│   │   ├── Middleware/
│   │   │   ├── EnsureRole.php          # role:campus_admin,...
│   │   │   ├── TenantScope.php         # bind institution/campus to request
│   │   │   └── EnsureActive.php        # block deactivated users/tenants
│   │   ├── Requests/                   # Form Requests, one folder per module
│   │   │   └── Campus/StoreCampusRequest.php ...
│   │   └── Resources/                  # API Resources + Collections
│   │       └── CampusResource.php ...
│   ├── Models/
│   │   ├── Concerns/
│   │   │   ├── BelongsToCampus.php     # trait: global scope + auto-fill campus_id
│   │   │   └── BelongsToInstitution.php
│   │   ├── Scopes/
│   │   │   └── CampusScope.php         # global query scope
│   │   ├── User.php ... Attendance.php
│   ├── Policies/
│   │   ├── CampusPolicy.php ... AttendancePolicy.php
│   ├── Providers/
│   │   └── AuthServiceProvider.php     # policy map + gates
│   └── Services/
│       ├── Contracts/                  # interfaces (DI)
│       ├── Auth/AuthService.php
│       ├── Institution/InstitutionService.php
│       ├── Campus/CampusService.php
│       ├── Academic/{Department,Semester,Section,Subject,AcademicYear}Service.php
│       ├── People/{FacultyService,StudentService}.php
│       ├── Attendance/{FacultyAllocation,AttendanceSession,Attendance}Service.php
│       ├── Dashboard/DashboardService.php
│       └── Support/QueryPipeline.php   # search/sort/filter/paginate helper
├── bootstrap/app.php                    # Laravel 11 app + middleware aliases
├── config/
├── database/
│   ├── factories/
│   ├── migrations/                      # one per table (§3)
│   └── seeders/
│       ├── SuperAdminSeeder.php
│       └── DemoInstitutionSeeder.php
├── routes/
│   └── api.php                          # grouped by portal/role
├── tests/
│   ├── Feature/                         # endpoint + isolation tests
│   └── Unit/                            # service tests
├── composer.json
└── .env.example
```

## 4.2 Frontend (React + Vite)

```
frontend/
├── src/
│   ├── api/
│   │   ├── axios.js                     # reusable instance + interceptors
│   │   └── endpoints/                   # per-module API call wrappers
│   ├── app/
│   │   ├── router.jsx                   # route tree
│   │   └── ProtectedRoute.jsx           # auth + role guard
│   ├── context/
│   │   └── AuthContext.jsx              # user, token, login/logout
│   ├── layouts/
│   │   ├── SuperAdminLayout.jsx
│   │   ├── InstitutionLayout.jsx
│   │   ├── CampusLayout.jsx
│   │   ├── FacultyLayout.jsx
│   │   └── StudentLayout.jsx
│   ├── components/
│   │   ├── common/                      # Table, Pagination, Modal, Toast, Spinner
│   │   ├── sidebar/                     # role-based menu config
│   │   └── forms/
│   ├── config/
│   │   └── navigation.js                # role → menu map
│   ├── features/                        # one folder per module (list/form/view)
│   │   ├── institutions/
│   │   ├── campuses/
│   │   ├── departments/
│   │   ├── ... subjects, faculty, students, allocations, attendance ...
│   │   └── dashboard/                   # role-specific dashboards
│   ├── pages/
│   │   ├── LoginPage.jsx
│   │   └── errors/ (403, 404, 500)
│   ├── hooks/                           # useAuth, useToast, usePaginatedQuery
│   ├── utils/
│   ├── App.jsx
│   └── main.jsx
├── package.json
├── vite.config.js
└── .env.example                         # VITE_API_BASE_URL
```

## 4.3 Naming & Convention Notes
- One Service + one Policy + one Resource + one Form Request folder per domain module.
- Controllers are thin and grouped by **portal** (SuperAdmin/Institution/Campus/Faculty/Student).
- Frontend `features/` mirror backend modules for easy mental mapping.
