# 9. Multi-Tenant Data Isolation Strategy

Isolation is the most critical requirement. We use a **single database, shared schema,
row-level tenancy** model with **two nested tenant keys**: `institution_id` (outer) and
`campus_id` (inner). Enforcement is layered so a bug in one layer cannot leak data.

## 9.1 Tenant Keys
- `institution_id` — present on `campuses`, `users` (institution admins), and derivable
  for all campus data via the campus.
- `campus_id` — **denormalized onto every academic table** (academic_years, departments,
  semesters, sections, subjects, faculties, students, faculty_allocations,
  attendance_sessions, attendance). This makes a single global scope sufficient.

## 9.2 Enforcement Layers (defense in depth)

### Layer 1 — Authentication context
On each request the authenticated `User` carries `role`, `institution_id`, `campus_id`.
`TenantScope` middleware reads these and binds a `TenantContext` singleton into the container.

### Layer 2 — Eloquent Global Scopes (automatic)
Traits applied to models:
- `BelongsToCampus` → adds a global `where campus_id = TenantContext::campusId()` and
  auto-fills `campus_id` on create.
- `BelongsToInstitution` → for institution-scoped reads, filters via campus relation
  (`whereHas('campus', institution_id = ...)`) or a denormalized `institution_id`.

Applied automatically for `campus_admin`, `faculty`, `student` (campus scope) and
`institution_admin` (institution scope). Bypassed only for `super_admin` on the
institution-level modules they are allowed to touch.

```php
// pseudocode
static::addGlobalScope('campus', function ($q) {
    if ($ctx = TenantContext::current()) {
        if ($ctx->campusId())      $q->where('campus_id', $ctx->campusId());
        elseif ($ctx->institutionId()) $q->whereIn('campus_id', $ctx->institutionCampusIds());
    }
});
```

### Layer 3 — Policies (per-record)
Every model has a Policy. Even if a scope were bypassed, the Policy re-checks that the
target record's `campus_id`/`institution_id` matches the actor, and enforces record-level
ownership (faculty → allocation ownership; student → own record).

### Layer 4 — Service-level Gate checks
Cross-model writes (e.g. creating an allocation referencing a subject + section) verify
that **all** referenced ids belong to the same campus before persisting, inside a
transaction. Foreign keys referencing another tenant are rejected with 403/422.

### Layer 5 — Validation (Form Requests)
`exists` rules are tenant-scoped (e.g. `Rule::exists('sections','id')->where('campus_id',$campusId)`)
so a user cannot even submit an id from another tenant.

## 9.3 Role → Scope Mapping

| Role | Effective filter |
|------|------------------|
| super_admin | none (institution-level modules only; no academic scopes exposed) |
| institution_admin | `campus_id IN (institution's campuses)` / `institution_id = X` |
| campus_admin | `campus_id = X` |
| faculty | `campus_id = X` **and** record ∈ own allocations |
| student | `campus_id = X` **and** record ∈ own student id |

## 9.4 Write-Path Safeguards
- `campus_id` / `institution_id` are **never** taken from client input — always set from
  the authenticated `TenantContext`.
- Bulk operations (attendance marking) validate every `student_id` belongs to the session's
  section/campus before upserting.

## 9.5 Testing the Isolation
Feature tests assert that:
- Campus A admin gets `404/403` for Campus B resources (by id).
- Institution X admin cannot read Institution Y data.
- Faculty cannot mark attendance for a session outside their allocations.
- Student cannot read another student's attendance.
- List endpoints never return cross-tenant rows even with crafted `filter[]` params.

## 9.6 Why not database-per-tenant
A shared schema with row-level scoping keeps migrations, reporting, and cross-campus
institution analytics simple while the layered enforcement provides strong isolation.
The `campus_id` denormalization keeps queries index-friendly at scale. Database-per-tenant
can be revisited if a client contractually requires physical isolation.
