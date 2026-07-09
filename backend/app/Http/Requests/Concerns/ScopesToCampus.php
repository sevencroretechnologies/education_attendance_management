<?php

namespace App\Http\Requests\Concerns;

use App\Support\TenantContext;
use Illuminate\Validation\Rule;

/**
 * Shared campus-scoping helpers for campus-owned resource requests.
 *
 * Campus-scoped roles (campus admin / faculty / student) operate implicitly on
 * their own campus — `campus_id` is never accepted from input and is auto-filled
 * by the tenant context. Institution admins operate across every campus in their
 * institution, so they must supply a `campus_id` that belongs to that institution.
 */
trait ScopesToCampus
{
    protected function tenantContext(): TenantContext
    {
        return app(TenantContext::class);
    }

    /** Whether the current actor manages a whole institution (all its campuses). */
    protected function actsInstitutionWide(): bool
    {
        return $this->tenantContext()->scopesToInstitution();
    }

    /** The campus a record belongs to / is being created in. */
    protected function targetCampusId(): ?int
    {
        if ($this->actsInstitutionWide()) {
            $value = $this->input('campus_id');

            return is_numeric($value) ? (int) $value : null;
        }

        return $this->tenantContext()->campusId();
    }

    /**
     * Campus ids that related foreign keys are allowed to reference. A single
     * target campus when known; otherwise every campus in the institution.
     *
     * @return array<int, int>
     */
    protected function scopeCampusIds(): array
    {
        if ($this->actsInstitutionWide()) {
            $target = $this->targetCampusId();
            if ($target !== null) {
                return [$target];
            }

            return $this->tenantContext()->institutionCampusIds() ?: [0];
        }

        return [$this->tenantContext()->campusId() ?? 0];
    }

    /**
     * Validation rules for the `campus_id` field. Enforced (and thus accepted)
     * only for institution admins; empty for campus-scoped roles so the field
     * is stripped from validated input and auto-filled instead.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function campusIdRules(): array
    {
        if (! $this->actsInstitutionWide()) {
            return [];
        }

        return [
            'campus_id' => ['required', 'integer', Rule::in($this->tenantContext()->institutionCampusIds() ?: [0])],
        ];
    }
}
