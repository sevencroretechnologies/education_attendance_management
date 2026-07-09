<?php

namespace App\Services\Campus;

use App\Enums\Role;
use App\Models\Campus;
use App\Models\User;
use App\Services\BaseService;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CampusService extends BaseService
{
    public function __construct(private readonly TenantContext $tenant) {}

    protected function model(): string
    {
        return Campus::class;
    }

    /**
     * Create a campus (scoped to the institution admin's institution) and an
     * optional campus admin user.
     */
    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $adminData = $data['admin'] ?? null;
            unset($data['admin']);

            $data['institution_id'] ??= $this->tenant->institutionId();

            /** @var Campus $campus */
            $campus = Campus::create($data);

            if ($adminData !== null) {
                User::create([
                    'institution_id' => $campus->institution_id,
                    'campus_id' => $campus->id,
                    'role' => Role::CampusAdmin,
                    'name' => $adminData['name'],
                    'email' => $adminData['email'],
                    'password' => $adminData['password'],
                    'status' => true,
                ]);
            }

            return $campus->refresh();
        });
    }
}
