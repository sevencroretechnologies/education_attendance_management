# 7. Role & Permission Matrix

Legend: **F** = Full CRUD (+restore/force/activate/deactivate) · **RW** = create/update ·
**R** = read only · **R (own)** = read only own records · **R (scope)** = read within tenant ·
**—** = no access.

## 7.1 Module × Role

| Module | Super Admin | Institution Admin | Campus Admin | Faculty | Student |
|--------|:-----------:|:-----------------:|:------------:|:-------:|:-------:|
| Institution Types | **F** | — | — | — | — |
| Institutions | **F** | — | — | — | — |
| Reset Institution Password | **RW** | — | — | — | — |
| Campuses | R (all) | **F** (own inst.) | R (own) | — | — |
| Academic Years | — | R (scope) | **F** | R (scope) | R (own) |
| Departments | — | R (scope) | **F** | R (scope) | R (own) |
| Semesters | — | R (scope) | **F** | R (scope) | R (own) |
| Sections | — | R (scope) | **F** | R (scope) | R (own) |
| Subjects | — | R (scope) | **F** | R (assigned) | R (own) |
| Faculty | — | R (scope) | **F** | R (self) | — |
| Students | — | R (scope) | **F** | R (in class) | R (self) |
| Faculty Allocations | — | R (scope) | **F** | R (own) | — |
| Attendance Sessions | — | R (scope) | **F** | RW (own) | R (own) |
| Attendance | — | R (scope) | **F** | RW (own sessions) | R (own) |
| Reports | Institutions | Institution-wide | Campus-wide | Own classes | Own |
| Analytics | Platform/Institutions | Institution | Campus | — | — |
| Campus Settings/Profile | — | R (scope) | **RW** | — | — |
| Own Profile | RW | RW | RW | RW | RW |

## 7.2 Data Scope per Role

| Role | Scope boundary | Enforced by |
|------|----------------|-------------|
| Super Admin | Global, but institution-level modules only | Role middleware; no student/attendance routes |
| Institution Admin | `institution_id = user.institution_id` (all its campuses) | InstitutionScope + policies |
| Campus Admin | `campus_id = user.campus_id` | CampusScope + policies |
| Faculty | Own `faculty_allocations` (subjects/sections assigned) | Policy: allocation ownership |
| Student | Own `student` record + own `attendance` | Policy: record ownership |

## 7.3 Enforcement Layers
1. **Route middleware** `role:...` — coarse gate per portal.
2. **Tenant middleware + global scopes** — automatic `institution_id`/`campus_id` filtering.
3. **Policies** — per-record checks (e.g. faculty may only mark attendance for a session
   belonging to one of their allocations).
4. **Service-level Gate checks** — defense in depth for cross-model operations.

## 7.4 Key Rules (explicit)
- Super Admin **cannot** access students or attendance (no such routes exposed to the role).
- Institution Admin has **read** access to all academic data across every campus in the
  institution, and **full** management of campuses; they do **not** manage individual
  students/faculty (that is Campus Admin's job) — configurable if broader write is desired.
- Campus Admin is fully sandboxed to one campus and cannot see institution settings.
- Faculty can only touch attendance for sessions under their own allocations.
- Students can only read their own records.
