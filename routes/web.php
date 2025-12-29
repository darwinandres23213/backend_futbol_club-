<?php

use Illuminate\Support\Facades\Route;

// Ruta 'login' temporal para evitar el error "Route [login] not defined"
// Esta ruta nunca se usará realmente, pero evita que Laravel falle
// cuando intenta redirigir en excepciones de autenticación
Route::get('/login', function () {
    return response()->json([
        'success' => false,
        'message' => 'Por favor, usa la API para autenticarte: POST /api/v1/login',
    ], 401);
})->name('login');


