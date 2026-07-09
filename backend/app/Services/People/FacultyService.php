<?php

namespace App\Services\People;

use App\Enums\Role;
use App\Models\Faculty;
use App\Models\User;
use App\Services\BaseService;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FacultyService extends BaseService
{
    public function __construct(private readonly TenantContext $tenant) {}

    protected function model(): string
    {
        return Faculty::class;
    }

    /**
     * Create a faculty profile together with its login user (role=faculty).
     */
    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $campusId = $data['campus_id'] ?? $this->tenant->campusId();

            $user = User::create([
                'institution_id' => $this->tenant->institutionId(),
                'campus_id' => $campusId,
                'role' => Role::Faculty,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status' => $data['status'] ?? true,
            ]);

            return Faculty::create([
                'user_id' => $user->id,
                'campus_id' => $campusId,
                'department_id' => $data['department_id'] ?? null,
                'employee_code' => $data['employee_code'],
                'phone' => $data['phone'] ?? null,
                'designation' => $data['designation'] ?? null,
                'status' => $data['status'] ?? true,
            ]);
        });
    }

    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            /** @var Faculty $model */
            $userFields = array_filter([
                'name' => $data['name'] ?? null,
                'email' => $data['email'] ?? null,
                'status' => $data['status'] ?? null,
            ], fn ($v) => $v !== null);

            if (! empty($data['password'])) {
                $userFields['password'] = $data['password'];
            }
            if ($userFields !== []) {
                $model->user->update($userFields);
            }

            $model->update(array_intersect_key($data, array_flip([
                'department_id', 'employee_code', 'phone', 'designation', 'status',
            ])));

            return $model->refresh();
        });
    }
}
