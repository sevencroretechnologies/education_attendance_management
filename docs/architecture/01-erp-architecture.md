# 1. ERP Architecture

## 1.1 Overview

The system is a **multi-tenant ERP** where a single platform serves many educational
groups. It is delivered as two deployable applications:

- **API Backend** — Laravel 11 REST API (stateless, token-authenticated via Sanctum).
- **SPA Frontend** — React single-page app consuming the API via Axios.

```
┌──────────────────────────────────────────────────────────────┐
│                      React SPA (browser)                       │
│   AuthContext · Axios instance · Protected & Role Routes       │
│   Role Layouts (SuperAdmin / Institution / Campus / Faculty /  │
│                 Student) · Toasts · Session handling           │
└───────────────────────────┬────────────────────────────────────┘
                            │  HTTPS  (Bearer token, JSON)
                            ▼
┌──────────────────────────────────────────────────────────────┐
│                    Laravel 11 REST API                         │
│                                                                │
│  Routes (api.php)                                              │
│     │                                                          │
│     ▼                                                          │
│  Middleware  (auth:sanctum · role · tenant.scope · active)     │
│     │                                                          │
│     ▼                                                          │
│  Form Requests (validation)                                    │
│     │                                                          │
│     ▼                                                          │
│  Controllers  (thin: validate → call service → return JSON)    │
│     │                                                          │
│     ▼                                                          │
│  Policies (authorization)   Services (business logic + Tx)     │
│     │                              │                           │
│     ▼                              ▼                           │
│  API Resources (output)     Eloquent Models (+ Global Scopes)  │
│                                    │                           │
└────────────────────────────────────┼───────────────────────────┘
                                     ▼
                             ┌───────────────┐
                             │   MySQL 8     │
                             └───────────────┘
```

## 1.2 Architectural Layers (Backend)

| Layer | Responsibility | Rule |
|-------|----------------|------|
| **Routes** | Map URI + verb to controller, attach middleware | Group by role/portal |
| **Middleware** | AuthN, role gate, tenant scoping, active-status check | No business logic |
| **Form Requests** | Validation + authorize() | No persistence |
| **Controllers** | Orchestrate: validate → service → resource response | **No business logic** |
| **Policies** | Per-model authorization (ownership + role) | Pure authorization |
| **Services** | Business logic, DB transactions, cross-model ops | Injected via DI |
| **Resources** | Shape JSON output | No queries |
| **Models** | Eloquent relationships, casts, global tenant scopes, soft deletes | Thin |

**Golden rule:** Controllers only validate requests, call Services, and return
standardized API responses. All business logic lives in Services.

## 1.3 Design Principles

- **SOLID** — single-responsibility services, interfaces for swappable pieces (e.g. auth, reports).
- **PSR-12** coding standard, enforced via Laravel Pint.
- **Dependency Injection** — services and repositories resolved from the container.
- **Transactions** — any multi-write operation is wrapped in `DB::transaction()`.
- **Soft Deletes** everywhere academic data lives, enabling Restore / Permanent Delete.
- **Standardized API envelope** for every response (see API doc).

## 1.4 Cross-Cutting Concerns

| Concern | Mechanism |
|---------|-----------|
| Authentication | Laravel Sanctum personal access tokens |
| Authorization | Policies + `role` middleware + Gate checks in services |
| Tenancy | `tenant.scope` middleware + Eloquent global scopes (institution_id / campus_id) |
| Validation | Form Request classes per action |
| Error handling | Exception handler → standardized JSON envelope |
| Pagination/Search/Sort/Filter | Reusable query pipeline (`spatie/laravel-query-builder` or custom trait) |
| Auditing | `created_by` / `updated_by` columns + optional activity log |
| Rate limiting | Laravel throttle middleware on auth + write routes |

## 1.5 Tenancy Boundaries

- **Institution** = top-level tenant. An Institution Admin never crosses into another institution.
- **Campus** = operational tenant. A Campus Admin, Faculty, and Student are all bound to one campus.
- **Super Admin** = platform operator, tenant-agnostic, but restricted to institution-level
  management (types, institutions, analytics) — never touches students/attendance.

See [09 — Multi-Tenant Data Isolation Strategy](./09-multi-tenant-isolation.md) for enforcement details.
