<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;

/**
 * Holds the resolved tenant scope for the current request. Bound as a singleton
 * by the TenantScope middleware and consumed by Eloquent global scopes.
 */
class TenantContext
{
    private ?int $institutionId = null;

    private ?int $campusId = null;

    private ?Role $role = null;

    private bool $resolved = false;

    /** Campus ids belonging to the institution (for institution-admin scope). */
    private ?array $institutionCampusIds = null;

    public function setFromUser(User $user): void
    {
        $this->role = $user->role;
        $this->institutionId = $user->institution_id;
        $this->campusId = $user->campus_id;
        $this->resolved = true;
    }

    public function isResolved(): bool
    {
        return $this->resolved;
    }

    public function role(): ?Role
    {
        return $this->role;
    }

    public function institutionId(): ?int
    {
        return $this->institutionId;
    }

    public function campusId(): ?int
    {
        return $this->campusId;
    }

    /** Whether campus-level global scoping should apply to queries. */
    public function scopesToCampus(): bool
    {
        return $this->campusId !== null
            && in_array($this->role, [Role::CampusAdmin, Role::Faculty, Role::Student], true);
    }

    /** Whether institution-level global scoping should apply to queries. */
    public function scopesToInstitution(): bool
    {
        return $this->role === Role::InstitutionAdmin && $this->institutionId !== null;
    }

    public function setInstitutionCampusIds(array $ids): void
    {
        $this->institutionCampusIds = $ids;
    }

    /** @return array<int, int>|null */
    public function institutionCampusIds(): ?array
    {
        return $this->institutionCampusIds;
    }
}
