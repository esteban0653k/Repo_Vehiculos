<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculosController;
use Illuminate\Support\Facades\Route;

// RUTAS PUBLICAS (No requieren token)
Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/usuarios', [UsuarioController::class, 'store']);
});

// RUTAS PROTEGIDAS (Requieren token JWT)
Route::prefix('v1')->middleware('auth:api')->group(function () {

    // AUTENTICACION
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    // ROLES
    Route::get('/roles/nombre/{nombre}', [RoleController::class, 'findByNombre']);
    Route::apiResource('roles', RoleController::class);

    // USUARIOS (Todas protegidas excepto store, que ya es pública arriba)
    Route::get('/usuarios/buscar/nombre/{name}', [UsuarioController::class, 'findByName']);
    Route::apiResource('usuarios', UsuarioController::class)->except(['store']);

    // VEHICULOS
    Route::get('/vehiculos/marca/{marca}', [VehiculosController::class, 'findByMarca']);
    Route::get('/vehiculos/placa/{placa}', [VehiculosController::class, 'findByPlaca']);
    Route::get('/vehiculos/modelo/{modelo}', [VehiculosController::class, 'findByModelo']);
    Route::get('/vehiculos/usuario/{usuarioId}', [VehiculosController::class, 'findByUsuario']);

    Route::apiResource('vehiculos', VehiculosController::class);

});
