<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;

Route::get('/', function () {
    return redirect('/proyectos');
});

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