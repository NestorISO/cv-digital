<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\ExperienciaController;
use App\Http\Controllers\HabilidadController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;

// Todas estas rutas empiezan con /api (lo define bootstrap/app.php).

// ================= RUTAS PÚBLICAS (sin token) =================
Route::post('/login', [AuthController::class, 'login']);

Route::get('/perfiles', [PerfilController::class, 'index']);
Route::get('/perfiles/{id}', [PerfilController::class, 'show']);

Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/cursos/{id}', [CursoController::class, 'show']);
Route::get('/habilidades', [HabilidadController::class, 'index']);
Route::get('/habilidades/{id}', [HabilidadController::class, 'show']);
Route::get('/experiencias', [ExperienciaController::class, 'index']);
Route::get('/experiencias/{id}', [ExperienciaController::class, 'show']);
Route::get('/proyectos', [ProyectoController::class, 'index']);
Route::get('/proyectos/{id}', [ProyectoController::class, 'show']);

// ================= RUTAS PROTEGIDAS (requieren token JWT) =================
// El middleware 'auth:api' revisa la cabecera "Authorization: Bearer <token>".
// Si el token falta, es inválido o expiró, responde 401 y no entra al controlador.
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::put('/perfiles/{id}', [PerfilController::class, 'update']);

    Route::post('/cursos', [CursoController::class, 'store']);
    Route::put('/cursos/{id}', [CursoController::class, 'update']);
    Route::delete('/cursos/{id}', [CursoController::class, 'destroy']);

    Route::post('/habilidades', [HabilidadController::class, 'store']);
    Route::put('/habilidades/{id}', [HabilidadController::class, 'update']);
    Route::delete('/habilidades/{id}', [HabilidadController::class, 'destroy']);

    Route::post('/experiencias', [ExperienciaController::class, 'store']);
    Route::put('/experiencias/{id}', [ExperienciaController::class, 'update']);
    Route::delete('/experiencias/{id}', [ExperienciaController::class, 'destroy']);

    Route::post('/proyectos', [ProyectoController::class, 'store']);
    Route::put('/proyectos/{id}', [ProyectoController::class, 'update']);
    Route::delete('/proyectos/{id}', [ProyectoController::class, 'destroy']);
});
