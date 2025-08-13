<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create role IDs
        $employeeRole = Role::firstOrCreate(['name' => 'employee'], [
            'description' => 'Regular employee with basic access'
        ]);
        
        $ownerRole = Role::firstOrCreate(['name' => 'owner'], [
            'description' => 'Business owner with management access'
        ]);
        
        $adminRole = Role::firstOrCreate(['name' => 'admin'], [
            'description' => 'System administrator with full access'
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // Create owner user
        User::create([
            'name' => 'Owner User',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role_id' => $ownerRole->id,
        ]);

        // Create employee user
        User::create([
            'name' => 'Employee User',
            'email' => 'employee@example.com',
            'password' => Hash::make('password'),
            'role_id' => $employeeRole->id,
        ]);

        // Create additional random users with specific roles
        User::factory(5)->employee()->create();
        User::factory(3)->owner()->create();
        User::factory(2)->admin()->create();
    }
}
