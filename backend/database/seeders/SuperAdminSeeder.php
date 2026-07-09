<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@erp.test'],
            [
                'role' => Role::SuperAdmin,
                'name' => 'Super Admin',
                'password' => 'Password123!',
                'status' => true,
            ]
        );
    }
}
