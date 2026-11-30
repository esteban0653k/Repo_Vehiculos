<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculosController;

Route::prefix("v1")->group(function () {
    Route::apiResource("vehiculos", VehiculosController::class);
    Route::get("vehiculos/marca/{nombre_marca}", [VehiculosController::class, "findByMarca"]);
    Route::get("vehiculos/placa/{nombre_placa}", [VehiculosController::class, "findByPlaca"]);
    Route::get("vehiculos/modelo/{nombre_modelo}", [VehiculosController::class, "findByModelo"]);
    Route::get("vehiculos/usuario/{userId}", [VehiculosController::class, "findByUsuario"]);
});




