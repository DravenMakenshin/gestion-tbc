<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\CentroController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CalificacionController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/importar', [ImportController::class, 'importar']);

Route::get('/centros', [CentroController::class, 'index']);
Route::get('/centros/{id}', [CentroController::class, 'show']);

Route::get('/alumnos', [AlumnoController::class, 'index']);
Route::get('/alumnos/{id}', [AlumnoController::class, 'show']);
Route::get('/alumnos/{id}/edit', [AlumnoController::class, 'edit']);
Route::put('/alumnos/{id}', [AlumnoController::class, 'update']);

Route::get('/calificaciones', [CalificacionController::class, 'index']);
Route::post('/calificaciones', [CalificacionController::class, 'store']);
Route::get('/api/alumnos/{id}', [AlumnoController::class, 'json']);