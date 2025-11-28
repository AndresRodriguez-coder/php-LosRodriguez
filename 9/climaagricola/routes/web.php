<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClimaController;
use App\Http\Controllers\ReporteController;

Route::get('/', function(){ return redirect()->route('clima.dashboard'); });

Route::get('/dashboard', [ClimaController::class,'dashboard'])->name('clima.dashboard');
Route::get('/mapa', [ClimaController::class,'mapa'])->name('clima.mapa');
Route::get('/reportes/mensual', [ReporteController::class,'mensual'])->name('reportes.mensual');
