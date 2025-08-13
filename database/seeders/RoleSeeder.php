<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'employee',
            'description' => 'Regular employee with basic access',
        ]);

        Role::create([
            'name' => 'owner',
            'description' => 'Business owner with management access',
        ]);

        Role::create([
            'name' => 'admin',
            'description' => 'System administrator with full access',
        ]);
    }
}
