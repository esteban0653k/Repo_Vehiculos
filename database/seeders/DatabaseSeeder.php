<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Usuario;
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

        $editorRole = Role::query()->firstOrCreate(
            ['name' => 'Editor'],
            ['description' => 'Acceso de consulta']
        );

        Usuario::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrador de prueba',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        Usuario::query()->firstOrCreate(
            ['email' => 'editor@example.com'],
            [
                'role_id' => $editorRole->id,
                'name' => 'Editor de prueba',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
