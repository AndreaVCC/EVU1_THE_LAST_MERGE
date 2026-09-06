<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * API REST de Proyectos (Unidad 3).
 *
 * Expone el CRUD de proyectos como servicio HTTP, devolviendo JSON
 * y los códigos de estado exigidos por la evaluación:
 *  - POST      /api/proyectos       -> 201 (creado)
 *  - GET       /api/proyectos       -> 200 (listado, [] si no hay registros)
 *  - GET       /api/proyectos/{id}  -> 200 (encontrado) / 404 (no existe)
 *  - PUT|PATCH /api/proyectos/{id}  -> 201 (actualizado) / 404 (no existe)
 *  - DELETE    /api/proyectos/{id}  -> 204 (eliminado, sin cuerpo) / 404 (no existe)
 */
class ProyectoApiController extends Controller
{
    /**
     * Reglas de validación para crear un proyecto.
     * Todos los campos son requeridos y no pueden estar vacíos.
     */
    private function reglasCreacion(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_inicio' => ['required', 'date'],
            'estado' => ['required', 'string', 'max:100'],
            'responsable' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Reglas de validación para actualizar un proyecto.
     * Se admite actualización total (PUT) o parcial (PATCH): si el campo
     * viene en la petición, no puede estar vacío ni ser inválido.
     */
    private function reglasActualizacion(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'fecha_inicio' => ['sometimes', 'required', 'date'],
            'estado' => ['sometimes', 'required', 'string', 'max:100'],
            'responsable' => ['sometimes', 'required', 'string', 'max:255'],
            'monto' => ['sometimes', 'required', 'numeric', 'min:0'],
        ];
    }

    // GET /api/proyectos -> 200, arreglo vacío si no hay registros
    public function index(): JsonResponse
    {
        $proyectos = Proyecto::all();

        return response()->json($proyectos, 200);
    }

    // POST /api/proyectos -> 201
    public function store(Request $request): JsonResponse
    {
        $validado = $request->validate($this->reglasCreacion());

        $proyecto = Proyecto::create($validado);

        return response()->json($proyecto, 201);
    }

    // GET /api/proyectos/{id} -> 200 si existe, 404 si no
    public function show($id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado.'], 404);
        }

        return response()->json($proyecto, 200);
    }

    // PUT|PATCH /api/proyectos/{id} -> 201 si se actualiza, 404 si no existe
    public function update(Request $request, $id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado.'], 404);
        }

        $validado = $request->validate($this->reglasActualizacion());

        $proyecto->update($validado);

        return response()->json($proyecto->fresh(), 201);
    }

    // DELETE /api/proyectos/{id} -> 204 (sin cuerpo) si se elimina, 404 si no existe
    public function destroy($id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) {
            return response()->json(['message' => 'Proyecto no encontrado.'], 404);
        }

        $proyecto->delete();

        return response()->json(null, 204);
    }
}
