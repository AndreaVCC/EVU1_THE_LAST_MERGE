<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/proyectos');
});

// Registro de Usuario
Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro');
Route::post('/registro', [AuthController::class, 'register'])->name('registro.store');

// Inicio de Sesión de Usuario
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('usuario.autenticado')->group(function () {
    // Listar todos
    Route::get('/proyectos', [ProyectoController::class, 'index']);

    // Agregar Proyecto
    Route::get('/proyectos/crear', [ProyectoController::class, 'create']);
    Route::post('/proyectos/crear', [ProyectoController::class, 'store']);

    // Obtener por ID
    Route::get('/proyectos/{id}', [ProyectoController::class, 'show']);

    // Actualizar por ID
    Route::get('/proyectos/{id}/editar', [ProyectoController::class, 'edit']);
    Route::post('/proyectos/{id}/actualizar', [ProyectoController::class, 'update']);

    // Eliminar por ID
    Route::get('/proyectos/{id}/eliminar', [ProyectoController::class, 'deleteConfirm']);
    Route::post('/proyectos/{id}/eliminar', [ProyectoController::class, 'destroy']);
});