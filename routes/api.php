<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProyectoApiController;

// API REST de Proyectos (Unidad 3)
// GET /api/proyectos, POST /api/proyectos, GET /api/proyectos/{id},
// PUT|PATCH /api/proyectos/{id}, DELETE /api/proyectos/{id}
Route::apiResource('proyectos', ProyectoApiController::class);
