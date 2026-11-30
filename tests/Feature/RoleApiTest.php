<?php

use App\Models\Role;

it('lists roles', function () {
    Role::create(['nombre' => 'Administrador', 'descripcion' => 'Acceso total', 'estado' => true]);
    Role::create(['nombre' => 'Conductor', 'descripcion' => 'Usuario operativo', 'estado' => false]);

    $response = $this->getJson('/api/v1/roles');

    $response->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.nombre', 'Administrador');
});

it('creates a role and enforces unique nombre', function () {
    $response = $this->postJson('/api/v1/roles', [
        'nombre' => 'Supervisor',
        'descripcion' => 'Supervisa operaciones',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.nombre', 'Supervisor')
        ->assertJsonPath('data.estado', true);

    $this->assertDatabaseHas('roles', [
        'nombre' => 'Supervisor',
        'estado' => true,
    ]);

    $duplicate = $this->postJson('/api/v1/roles', [
        'nombre' => 'Supervisor',
    ]);

    $duplicate->assertUnprocessable()
        ->assertJsonValidationErrors(['nombre']);
});

it('shows, updates, and deletes a role', function () {
    $role = Role::create(['nombre' => 'Operador', 'descripcion' => 'Inicial', 'estado' => true]);

    $this->getJson("/api/v1/roles/{$role->id}")
        ->assertOk()
        ->assertJsonPath('data.nombre', 'Operador');

    $this->putJson("/api/v1/roles/{$role->id}", [
        'nombre' => 'Operador Senior',
        'estado' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.nombre', 'Operador Senior')
        ->assertJsonPath('data.estado', false);

    $this->deleteJson("/api/v1/roles/{$role->id}")
        ->assertOk();

    $this->assertDatabaseMissing('roles', ['id' => $role->id]);

    $this->getJson("/api/v1/roles/{$role->id}")
        ->assertNotFound();
});

it('filters roles by nombre and estado', function () {
    Role::create(['nombre' => 'Administrador', 'estado' => true]);
    Role::create(['nombre' => 'Invitado', 'estado' => false]);

    $this->getJson('/api/v1/roles/nombre/admin')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.nombre', 'Administrador');

    $this->getJson('/api/v1/roles/estado/false')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.nombre', 'Invitado');

    $this->getJson('/api/v1/roles/estado/invalido')
        ->assertUnprocessable();
});

it('returns configured permissions for a role', function () {
    config(['rol.administrador' => ['ver_roles', 'crear_roles']]);

    $admin = new Role(['nombre' => 'Administrador']);
    $sinConfig = new Role(['nombre' => 'Otro']);
    $sinNombre = new Role;

    expect($admin->permissions())->toBe(['ver_roles', 'crear_roles'])
        ->and($sinConfig->permissions())->toBe([])
        ->and($sinNombre->permissions())->toBe([]);
});
