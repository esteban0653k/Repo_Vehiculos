<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase;

function actAsAdministrator(TestCase $test): void
{
    $role = Role::create(['name' => 'Administrador', 'description' => 'Acceso total']);

    $user = User::create([
        'role_id' => $role->id,
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $test->actingAs($user, 'api');
}

it('lists roles', function () {
    Role::create(['name' => 'Administrador', 'description' => 'Acceso total']);
    Role::create(['name' => 'Conductor', 'description' => 'Usuario operativo']);

    $response = $this->getJson('/api/v1/roles');

    $response->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.name', 'Administrador');
});

it('creates a role and enforces unique name', function () {
    actAsAdministrator($this);

    $response = $this->postJson('/api/v1/roles', [
        'name' => 'Supervisor',
        'description' => 'Supervisa operaciones',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Supervisor');

    $this->assertDatabaseHas('roles', [
        'name' => 'Supervisor',
    ]);

    $duplicate = $this->postJson('/api/v1/roles', [
        'name' => 'Supervisor',
    ]);

    $duplicate->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});

it('forbids non administrators from creating roles', function () {
    $role = Role::create(['name' => 'Editor', 'description' => 'Solo lectura']);

    $user = User::create([
        'role_id' => $role->id,
        'name' => 'Editor',
        'email' => 'editor@example.com',
        'password' => 'password',
    ]);

    $this->actingAs($user, 'api')
        ->postJson('/api/v1/roles', ['name' => 'Nuevo'])
        ->assertForbidden();
});

it('shows, updates, and deletes a role', function () {
    actAsAdministrator($this);

    $role = Role::create(['name' => 'Operador', 'description' => 'Inicial']);

    $this->getJson("/api/v1/roles/{$role->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Operador');

    $this->putJson("/api/v1/roles/{$role->id}", [
        'name' => 'Operador Senior',
        'description' => 'Actualizado',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Operador Senior');

    $this->deleteJson("/api/v1/roles/{$role->id}")
        ->assertOk();

    $this->assertSoftDeleted('roles', ['id' => $role->id]);

    $this->getJson("/api/v1/roles/{$role->id}")
        ->assertNotFound();
});

it('filters roles by name', function () {
    Role::create(['name' => 'Administrador']);
    Role::create(['name' => 'Invitado']);

    $this->getJson('/api/v1/roles/nombre/admin')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Administrador');
});

it('returns configured permissions for a role', function () {
    config(['rol.administrador' => ['ver_roles', 'crear_roles']]);

    $admin = new Role(['name' => 'Administrador']);
    $sinConfig = new Role(['name' => 'Otro']);
    $sinNombre = new Role;

    expect($admin->permissions())->toBe(['ver_roles', 'crear_roles'])
        ->and($sinConfig->permissions())->toBe([])
        ->and($sinNombre->permissions())->toBe([]);
});
