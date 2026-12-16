<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReservaController;
use App\Http\Controllers\Api\SalonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Ruta de salones

Route::get('/salones', [SalonController::class, 'index']);
Route::post('/salones', [SalonController::class, 'store'])
    ->middleware('auth:sanctum');
Route::get('/salones/{id}', [SalonController::class, 'show']);
Route::patch('/salones/{id}', [SalonController::class, 'update'])
    ->middleware('auth:sanctum');
Route::delete('/salones/{id}', [SalonController::class, 'destroy'])
    ->middleware('auth:sanctum');

// Solicitar una reserva
Route::post('/reservas', [ReservaController::class, 'store'])
    ->middleware('auth:sanctum');

// Registro de usuarios

Route::post('/register', [AuthController::class, 'register']);

// Inicio de sesión
Route::post('/login', [AuthController::class, 'login']);

// Cierre de sesión (requiere autenticación)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

// Consultar reservas del usuario autenticado
Route::get('/reservas', [ReservaController::class, 'index'])
    ->middleware('auth:sanctum');

// Aprobar o rechazar una reserva
Route::patch('/reservas/{id}/estado', [ReservaController::class, 'cambiarEstado'])
    ->middleware('auth:sanctum');
