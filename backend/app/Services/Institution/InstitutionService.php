<?php

namespace App\Services\Institution;

use App\Enums\Role;
use App\Models\Institution;
use App\Models\User;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InstitutionService extends BaseService
{
    protected function model(): string
    {
        return Institution::class;
    }

    /**
     * Create an institution and (optionally) its first institution admin user.
     */
    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $adminData = $data['admin'] ?? null;
            unset($data['admin']);

            /** @var Institution $institution */
            $institution = Institution::create($data);

            if ($adminData !== null) {
                User::create([
                    'institution_id' => $institution->id,
                    'role' => Role::InstitutionAdmin,
                    'name' => $adminData['name'],
                    'email' => $adminData['email'],
                    'password' => $adminData['password'],
                    'status' => true,
                ]);
            }

            return $institution;
        });
    }
}
