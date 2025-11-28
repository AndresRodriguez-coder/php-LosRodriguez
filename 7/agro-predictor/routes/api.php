<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    LoteController,
    CultivoController,
    PrediccionController
};

Route::get('/', fn() => response()->json(['message' => 'API Sistema de Predicción Agrícola con IA']));

Route::apiResource('lotes', LoteController::class);
Route::apiResource('cultivos', CultivoController::class);
Route::get('predicciones', [PrediccionController::class, 'index']);
Route::post('predicciones/generar', [PrediccionController::class, 'generar']);
 
