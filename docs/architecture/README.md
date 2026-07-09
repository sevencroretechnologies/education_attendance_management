# ERP Attendance Management System — Design Documentation

> **Status: DESIGN / AWAITING APPROVAL.** No Laravel or React code has been written yet.
> This directory contains the full design that must be approved before implementation begins.

A production-ready, multi-tenant ERP Attendance Management System for educational groups
that own multiple institutions, each with multiple independent campuses.

## Design Artifacts

| # | Document | Description |
|---|----------|-------------|
| 1 | [ERP Architecture](./01-erp-architecture.md) | High-level system architecture, layers, tenancy model |
| 2 | [Entity Relationship Diagram](./02-erd.md) | Full ERD with cardinalities |
| 3 | [Database Schema](./03-database-schema.md) | Every table, column, type, index, and foreign key |
| 4 | [Folder Structure](./04-folder-structure.md) | Backend (Laravel 11) and frontend (React) layout |
| 5 | [API Documentation](./05-api-documentation.md) | Endpoints, request/response contracts, conventions |
| 6 | [Authentication Flow](./06-authentication-flow.md) | Sanctum-based auth, 5 portals, session handling |
| 7 | [Role & Permission Matrix](./07-role-permission-matrix.md) | What each role can do on each module |
| 8 | [Module Dependency Diagram](./08-module-dependency-diagram.md) | Module graph and build order dependencies |
| 9 | [Multi-Tenant Data Isolation Strategy](./09-multi-tenant-isolation.md) | How institution/campus isolation is enforced |
| 10 | [Development Roadmap](./10-development-roadmap.md) | Module-by-module phased implementation plan |

## Technology Stack

**Backend:** Laravel 11, PHP 8.3+, MySQL 8, Laravel Sanctum, REST APIs, Service Layer,
Form Request Validation, Policies, Middleware, DB Transactions, API Resources, Soft Deletes.

**Frontend:** React (Vite), Axios, React Router, Context API, Protected Routes,
Role-Based Layouts/Navigation, Toast Notifications, Session Expiration Handling.

## Tenancy Model (Summary)

```
Super Admin  ──owns──►  Institution  ──owns──►  Campus  ──owns──►  Academic Data
```

- **Institution** is the top tenant boundary.
- **Campus** is the operational tenant boundary — every academic record belongs to exactly one campus.
- Isolation is enforced via authenticated user scope + global query scopes + Policies + middleware.
