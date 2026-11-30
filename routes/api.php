<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculosController;
use Illuminate\Support\Facades\Route;

Route::prefix('/v1/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });
});

Route::prefix('/v1')->group(function () {
    Route::get('/roles', [RoleController::class, 'index']);
    Route::get('/roles/nombre/{nombre}', [RoleController::class, 'findByNombre']);
    Route::get('/roles/{role}', [RoleController::class, 'show']);

    Route::middleware('auth:api')->group(function () {
        Route::post('/roles', [RoleController::class, 'store']);
        Route::put('/roles/{role}', [RoleController::class, 'update']);
        Route::patch('/roles/{role}', [RoleController::class, 'update']);
        Route::delete('/roles/{role}', [RoleController::class, 'destroy']);
    });

    Route::get('/usuarios/buscar/nombre/{nombre}', [UsuarioController::class, 'findByName']);
    Route::apiResource('usuarios', UsuarioController::class);
});


Route::prefix("v1")->group(function () {
    Route::apiResource("vehiculos", VehiculosController::class);
    Route::get("vehiculos/marca/{nombre_marca}", [VehiculosController::class, "findByMarca"]);
    Route::get("vehiculos/placa/{nombre_placa}", [VehiculosController::class, "findByPlaca"]);
    Route::get("vehiculos/modelo/{nombre_modelo}", [VehiculosController::class, "findByModelo"]);
    Route::get("vehiculos/usuario/{userId}", [VehiculosController::class, "findByUsuario"]);
});