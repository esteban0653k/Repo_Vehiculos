<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\VehiculosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('roles/nombre/{nombre}', [RoleController::class, 'findByNombre'])->name('api.v1.roles.nombre');
    Route::apiResource('roles', RoleController::class)->whereNumber('role');
});

Route::prefix("v1")->group(function () {
    Route::apiResource("vehiculos", VehiculosController::class);
    Route::get("vehiculos/marca/{nombre_marca}", [VehiculosController::class, "findByMarca"]);
    Route::get("vehiculos/placa/{nombre_placa}", [VehiculosController::class, "findByPlaca"]);
    Route::get("vehiculos/modelo/{nombre_modelo}", [VehiculosController::class, "findByModelo"]);
    Route::get("vehiculos/usuario/{userId}", [VehiculosController::class, "findByUsuario"]);
});