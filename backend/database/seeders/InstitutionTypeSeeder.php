<?php

namespace Database\Seeders;

use App\Models\InstitutionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Reference data only — a starter set of institution types the Super Admin can
 * use (and extend) via CRUD. No login credentials are seeded here.
 */
class InstitutionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Society', 'University', 'College', 'School', 'PUC', 'Diploma'];

        foreach ($types as $name) {
            InstitutionType::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'status' => true]
            );
        }
    }
}
