<?php

namespace App\Services\People;

use App\Enums\Role;
use App\Models\Student;
use App\Models\User;
use App\Services\BaseService;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StudentService extends BaseService
{
    public function __construct(private readonly TenantContext $tenant) {}

    protected function model(): string
    {
        return Student::class;
    }

    /**
     * Create a student profile together with its login user (role=student).
     */
    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $campusId = $data['campus_id'] ?? $this->tenant->campusId();

            $user = User::create([
                'institution_id' => $this->tenant->institutionId(),
                'campus_id' => $campusId,
                'role' => Role::Student,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status' => $data['status'] ?? true,
            ]);

            return Student::create([
                'user_id' => $user->id,
                'campus_id' => $campusId,
                'section_id' => $data['section_id'],
                'roll_number' => $data['roll_number'],
                'admission_number' => $data['admission_number'] ?? null,
                'phone' => $data['phone'] ?? null,
                'guardian_name' => $data['guardian_name'] ?? null,
                'status' => $data['status'] ?? true,
            ]);
        });
    }

    public function update(Model $model, array $data): Model
    {
        return DB::transaction(function () use ($model, $data) {
            /** @var Student $model */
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
                'section_id', 'roll_number', 'admission_number', 'phone', 'guardian_name', 'status',
            ])));

            return $model->refresh();
        });
    }
}
