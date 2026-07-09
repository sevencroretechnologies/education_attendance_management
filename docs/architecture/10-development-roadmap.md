# 10. Development Roadmap

Module-by-module, dependency-ordered plan. Each module ships backend (migration →
model+scopes → service → form requests → policy → resource → controller → routes → tests)
**and** its frontend (API wrapper → feature list/form/view → route + sidebar entry).

Every CRUD module includes: Create, Update, View, Delete, Restore, Permanent Delete,
Activate, Deactivate, Search, Pagination, Sorting, Filtering, Validation, API Resource,
Service class, Soft Deletes.

## Phase 0 — Project Bootstrap
- Backend: `laravel new`, Sanctum, Pint, base architecture (envelope, exception handler,
  `QueryPipeline`, base Service/Resource, tenant scopes/traits/middleware, Enums).
- Frontend: Vite React app, Axios instance + interceptors, AuthContext, router,
  ProtectedRoute, common components (Table, Pagination, Modal, Toast, Spinner), error pages.
- MySQL config, `.env.example` for both apps, seeders scaffold, CI lint.

## Phase 1 — Authentication & Users
- `users` migration, User model, Sanctum tokens.
- Auth endpoints: login, logout, me, profile, update profile, change/forgot/reset password.
- Role + EnsureActive + TenantScope middleware.
- Frontend: LoginPage, session handling, role-based layout shells + sidebars, 403/404 pages.
- SuperAdminSeeder (one super admin).

## Phase 2 — Super Admin Domain
- Institution Types CRUD.
- Institutions CRUD + activate/deactivate + reset institution password.
- Super Admin Dashboard (totals, active count, types, institution list/status) + Analytics.
- Frontend: Super Admin portal screens.

## Phase 3 — Institution Admin Domain
- Campuses CRUD (create/update/activate/deactivate/delete/restore) — institution-scoped.
- Institution Dashboard (details, campus/faculty/student counts, attendance summary,
  campus list, recent activity).
- Institution-wide read views: faculty, students, attendance, departments, subjects,
  academic years, reports, analytics.
- Frontend: Institution portal + campus management.

## Phase 4 — Campus Academic Configuration
Campus-scoped CRUD, in dependency order:
1. Academic Years
2. Departments
3. Semesters
4. Sections
5. Subjects
- Frontend: campus config screens.

## Phase 5 — People (Campus)
- Faculty CRUD (creates linked `users` row, role=faculty).
- Students CRUD (creates linked `users` row, role=student, assigned to section).
- Frontend: faculty & student management.

## Phase 6 — Allocation & Attendance (Campus + Faculty)
- Faculty Allocations CRUD.
- Attendance Sessions CRUD.
- Attendance marking (bulk upsert, transactional) + update, close/lock session.
- Campus Admin dashboard (faculty/student/dept/class counts, today's attendance,
  statistics, recent sessions).
- Frontend: allocation + attendance screens.

## Phase 7 — Faculty Portal
- Faculty dashboard (assigned subjects, today's classes, pending attendance, history).
- Assigned subjects, attendance marking UI, attendance history, faculty reports.

## Phase 8 — Student Portal
- Student dashboard (attendance %, subjects, history, academic info).
- Profile, attendance, attendance percentage, reports, academic information.

## Phase 9 — Reports, Analytics & Dashboards Polish
- Cross-role reports (filters, export CSV/PDF optional).
- Institution & Campus analytics aggregations.
- Recent-activity feeds.

## Phase 10 — Hardening & Production Readiness
- Full isolation test suite (§9.5), policy tests, feature tests per module.
- Rate limiting, standardized error coverage, seed demo data (DemoInstitutionSeeder).
- Performance: indexes review, eager-loading, N+1 checks.
- Docs: OpenAPI/Postman collection, deployment guide (env, migrations, queue worker, build).
- CI: lint (Pint) + tests; frontend build.

## Delivery Approach
- Each phase is a reviewable PR (or a small set of PRs), tested before moving on.
- Backend and frontend for a module land together so each portal is demoable per phase.
- No code begins until this design is approved.
