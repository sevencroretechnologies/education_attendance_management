# 6. Authentication Flow

Auth uses **Laravel Sanctum** personal access tokens. There is **one** login endpoint
and **one** `users` table; the user's `role` + tenant ids (`institution_id`, `campus_id`)
determine which portal and data they can reach. The React app renders the correct portal
based on the authenticated user's role.

## 6.1 Login Sequence

```
React LoginPage
   │  POST /api/auth/login { email, password }
   ▼
AuthController@login
   │  validate (LoginRequest)
   ▼
AuthService::login()
   │  1. find active user by email
   │  2. verify password (Hash::check)
   │  3. ensure user.status = active
   │  4. ensure tenant active (institution/campus not deactivated)
   │  5. issue Sanctum token (abilities from role)
   ▼
Response { success, data: { token, user: {id, name, role, institution_id, campus_id} } }
   │
   ▼
React: AuthContext stores token + user → Axios sets Authorization header
   │
   ▼
Redirect to role home:
   super_admin        → /super-admin/dashboard
   institution_admin  → /institution/dashboard
   campus_admin       → /campus/dashboard
   faculty            → /faculty/dashboard
   student            → /student/dashboard
```

## 6.2 Request Authorization Pipeline (every protected request)
```
Bearer token
   ▼ auth:sanctum        → resolves authenticated user (else 401)
   ▼ EnsureActive        → 403 if user/tenant deactivated
   ▼ EnsureRole(role...) → 403 if role not permitted for the route
   ▼ TenantScope         → binds institution_id/campus_id from user to request context;
   │                       Eloquent global scopes then filter all queries
   ▼ Form Request        → 422 on invalid input
   ▼ Controller → Policy check → Service → Resource
```

## 6.3 Token & Session Handling
- Tokens stored client-side (memory + `localStorage` fallback) in `AuthContext`.
- Axios **request interceptor** attaches `Authorization: Bearer`.
- Axios **response interceptor**: on `401`, clears auth state, shows "Session expired"
  toast, and redirects to `/login`.
- Logout calls `POST /api/auth/logout` (revokes current token) then clears context.
- Optional token expiration (`sanctum.expiration`) configurable; refresh via re-login.

## 6.4 Password Management
- **Change password** (authenticated): verify current, set new, revoke other tokens.
- **Forgot password**: generate signed token, email reset link (queued mailer).
- **Reset password**: validate token + email, set new password, invalidate token.
- **Super Admin → Reset Institution Password**: super admin can reset an institution
  admin's password (issues temporary password / reset token) without knowing current.

## 6.5 Role Abilities (Sanctum token abilities)
On login the token is granted abilities matching the role, e.g.:
- `super_admin`: `institutions:*`, `institution-types:*`, `analytics:read`
- `institution_admin`: `campuses:*`, `institution-data:read`
- `campus_admin`: `campus:*`
- `faculty`: `attendance:mark`, `own:read`
- `student`: `own:read`

Abilities are a secondary guard; Policies + tenant scope remain the primary enforcement.

## 6.6 Frontend Route Protection
- `ProtectedRoute` checks: authenticated? role allowed for this route subtree?
  - not authenticated → `/login`
  - authenticated but wrong role → `/403`
- Role-based layout + sidebar rendered from `config/navigation.js` keyed by role.
