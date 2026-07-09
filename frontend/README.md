# ERP Attendance — Frontend

React 19 + Vite SPA for the multi-tenant ERP Attendance Management System. Talks to the
Laravel API (`../backend`) via a reusable Axios client with Sanctum token auth.

## Stack

- React 19 + React Router 7
- Axios (token injection + global 401 handling)
- Context API for auth and toast notifications
- Plain CSS (`src/index.css`)

## Setup

```bash
npm install
cp .env.example .env   # optional: override VITE_API_BASE_URL
npm run dev            # http://localhost:5173
```

The dev server proxies `/api` to `http://127.0.0.1:8000` (override with `VITE_API_PROXY`).
Make sure the backend is running (`php artisan serve` in `../backend`).

## Scripts

- `npm run dev` — start dev server
- `npm run build` — production build to `dist/`
- `npm run preview` — preview the production build
- `npm run lint` — ESLint

## Structure

```
src/
  api/client.js         Axios instance, token helpers, error parser
  config/roles.js       Role constants, per-role home + navigation
  context/              AuthContext, ToastContext
  components/           ProtectedRoute, CrudPage, Modal, Loading, StatCard, ...
  hooks/                useApi, useOptions
  layouts/              DashboardLayout (sidebar + topbar)
  pages/                Login, error pages, dashboards, per-portal CRUD screens
```

## Portals

Five role-based portals (super admin, institution admin, campus admin, faculty, student),
each with a dashboard and the CRUD/attendance screens allowed for that role. Routes are
guarded by `ProtectedRoute`, which redirects unauthenticated users to `/login` and
role-mismatches to `/forbidden`.

Demo accounts (seeded, password `Password123!`): `superadmin@erp.test`,
`institution@erp.test`, `campus@erp.test`, `faculty@erp.test`, `student1@erp.test`.
