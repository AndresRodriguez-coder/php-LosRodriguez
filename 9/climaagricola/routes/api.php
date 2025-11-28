<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClimaApiController;

Route::get('/clima', [ClimaApiController::class,'obtenerClima']);
Route::get('/alertas', function(){ return \App\Models\Alerta::latest()->take(50)->get(); });
