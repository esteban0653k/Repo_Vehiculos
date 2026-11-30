<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->firstOrCreate(
            ['name' => 'Administrador'],
            ['description' => 'Acceso total']
        );

        Role::query()->firstOrCreate(
            ['name' => 'Editor'],
            ['description' => 'Acceso de consulta']
        );

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
