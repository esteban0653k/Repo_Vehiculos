<?php

use App\Http\Controllers\RoleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::get('roles/nombre/{nombre}', [RoleController::class, 'findByNombre'])->name('api.v1.roles.nombre');
    Route::get('roles/estado/{estado}', [RoleController::class, 'findByEstado'])->name('api.v1.roles.estado');

    Route::apiResource('roles', RoleController::class)->whereNumber('role');
});
