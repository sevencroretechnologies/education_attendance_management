# 5. API Documentation

Base URL: `/api`. All requests/responses are JSON. Authenticated requests send
`Authorization: Bearer <sanctum_token>`.

## 5.1 Standard Response Envelope

**Success**
```json
{ "success": true, "message": "Operation completed successfully.", "data": {} }
```
**Validation error** (HTTP 422)
```json
{ "success": false, "message": "Validation failed.", "errors": {} }
```
**Error** (HTTP 4xx/5xx)
```json
{ "success": false, "message": "Something went wrong." }
```

Paginated list `data`:
```json
{
  "success": true,
  "message": "...",
  "data": {
    "items": [],
    "meta": { "current_page": 1, "per_page": 15, "total": 120, "last_page": 8 }
  }
}
```

## 5.2 Common List Query Parameters
`?search=term&sort=-created_at&filter[status]=1&page=2&per_page=15`
- `search` — free text over designated columns.
- `sort` — comma list; `-` prefix = descending.
- `filter[field]` — exact/`in` filters (incl. `trashed=with|only` for soft-deleted).
- `page`, `per_page`.

## 5.3 Standard CRUD Endpoints (per module)
For each module `{m}` the following are provided (guarded by role/policy):

| Method | Path | Action |
|--------|------|--------|
| GET | `/api/{m}` | list (search/sort/filter/paginate) |
| POST | `/api/{m}` | create |
| GET | `/api/{m}/{id}` | view |
| PUT/PATCH | `/api/{m}/{id}` | update |
| DELETE | `/api/{m}/{id}` | soft delete |
| POST | `/api/{m}/{id}/restore` | restore |
| DELETE | `/api/{m}/{id}/force` | permanent delete |
| PATCH | `/api/{m}/{id}/activate` | activate |
| PATCH | `/api/{m}/{id}/deactivate` | deactivate |

## 5.4 Authentication
| Method | Path | Notes |
|--------|------|-------|
| POST | `/api/auth/login` | `{email, password}` → token + user |
| POST | `/api/auth/logout` | revoke current token |
| GET | `/api/auth/me` | current user (with role, tenant ids) |
| GET | `/api/auth/profile` | profile |
| PUT | `/api/auth/profile` | update profile |
| POST | `/api/auth/change-password` | authenticated |
| POST | `/api/auth/forgot-password` | send reset link/token |
| POST | `/api/auth/reset-password` | reset with token |

## 5.5 Portal Route Groups

### Super Admin (`role:super_admin`)
- `/api/super-admin/institution-types` — CRUD (+restore/force/activate/deactivate)
- `/api/super-admin/institutions` — CRUD + `POST /{id}/reset-password`
- `/api/super-admin/dashboard`
- `/api/super-admin/analytics`

### Institution Admin (`role:institution_admin`, tenant=institution)
- `/api/institution/campuses` — CRUD + activate/deactivate
- `/api/institution/dashboard`
- `/api/institution/faculty` (read across campuses)
- `/api/institution/students` (read)
- `/api/institution/attendance` (read)
- `/api/institution/departments` · `/subjects` · `/academic-years` (read)
- `/api/institution/reports` · `/analytics`

### Campus Admin (`role:campus_admin`, tenant=campus)
- `/api/campus/academic-years` — CRUD
- `/api/campus/departments` — CRUD
- `/api/campus/semesters` — CRUD
- `/api/campus/sections` — CRUD
- `/api/campus/subjects` — CRUD
- `/api/campus/faculty` — CRUD (creates linked user)
- `/api/campus/students` — CRUD (creates linked user)
- `/api/campus/faculty-allocations` — CRUD
- `/api/campus/attendance-sessions` — CRUD
- `/api/campus/attendance` — manage
- `/api/campus/dashboard`
- `/api/campus/reports` · `/settings` · `/profile`

### Faculty (`role:faculty`)
- `/api/faculty/dashboard`
- `/api/faculty/subjects` (assigned via allocations)
- `/api/faculty/attendance-sessions` — create/open/close own sessions
- `/api/faculty/attendance` — mark/update for own sessions
- `/api/faculty/attendance-history`
- `/api/faculty/reports`

### Student (`role:student`)
- `/api/student/dashboard`
- `/api/student/profile`
- `/api/student/attendance` (own)
- `/api/student/attendance-percentage`
- `/api/student/reports`
- `/api/student/academic-info`

## 5.6 Attendance Marking (key flow)
- `POST /api/faculty/attendance-sessions` → creates session for an allocation/date.
- `POST /api/faculty/attendance-sessions/{id}/mark` with
  `{ records: [{student_id, status, remarks?}] }` → bulk upsert inside a transaction.
- `PATCH /api/faculty/attendance-sessions/{id}/close` → locks the session.

## 5.7 HTTP Status Codes
`200` ok · `201` created · `204` no content · `401` unauthenticated · `403` forbidden
(policy/tenant) · `404` not found · `422` validation · `429` throttled · `500` server error.
All error bodies still use the standard envelope.
