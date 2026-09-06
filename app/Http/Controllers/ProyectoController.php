<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Services\UfService;

class ProyectoController extends Controller
{
    protected $ufService;

    // Inyectamos nuestro componente reutilizable de la UF
    public function __construct(UfService $ufService)
    {
        $this->ufService = $ufService;
    }

    // Obtener todos los proyectos
    public function index()
    {
        $proyectos = Proyecto::all();
        $uf = $this->ufService->obtenerUfDelDia();
        return view('proyectos.index', compact('proyectos', 'uf'));
    }

    // Controlador para crear un proyecto (Muestra formulario y guarda)
    public function create()
    {
        return view('proyectos.create');
    }

    public function store(Request $request)
    {
        $usuario = $request->session()->get('usuario_autenticado');

        $validado = $this->validarProyecto($request);

        Proyecto::create([
            'nombre' => $validado['nombre'],
            'fecha_inicio' => $validado['fecha_inicio'],
            'estado' => $validado['estado'],
            'responsable' => $validado['responsable'],
            'monto' => $validado['monto'],
            'created_by' => $usuario['id'] ?? null,
        ]);

        return redirect('/proyectos')->with('success', 'Proyecto creado exitosamente.');
    }

    // Obtener un proyecto por ID
    public function show($id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');
        return view('proyectos.show', compact('proyecto'));
    }

    // Actualizar proyecto por ID (Muestra formulario y actualiza)
    public function edit(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');

        if ($denegado = $this->verificarPropietario($request, $proyecto)) {
            return $denegado;
        }

        return view('proyectos.edit', compact('proyecto'));
    }

    public function update(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');

        if ($denegado = $this->verificarPropietario($request, $proyecto)) {
            return $denegado;
        }

        $validado = $this->validarProyecto($request);

        $proyecto->update([
            'nombre' => $validado['nombre'],
            'fecha_inicio' => $validado['fecha_inicio'],
            'estado' => $validado['estado'],
            'responsable' => $validado['responsable'],
            'monto' => $validado['monto'],
        ]);

        return redirect('/proyectos')->with('success', 'Proyecto actualizado exitosamente.');
    }

    // Eliminar proyecto por ID (Muestra vista de confirmación y elimina)
    public function deleteConfirm(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');

        if ($denegado = $this->verificarPropietario($request, $proyecto)) {
            return $denegado;
        }

        return view('proyectos.delete', compact('proyecto'));
    }

    public function destroy(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');

        if ($denegado = $this->verificarPropietario($request, $proyecto)) {
            return $denegado;
        }

        $proyecto->delete();

        return redirect('/proyectos')->with('error', 'Proyecto eliminado.');
    }

    /**
     * Reglas de validación comunes para crear/actualizar un proyecto.
     */
    private function validarProyecto(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_inicio' => ['required', 'date'],
            'estado' => ['required', 'string', 'max:100'],
            'responsable' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'numeric', 'min:0'],
        ], [
            'nombre.required' => 'El nombre del proyecto es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date' => 'La fecha de inicio debe ser una fecha válida.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.max' => 'El estado no puede superar los 100 caracteres.',
            'responsable.required' => 'El responsable es obligatorio.',
            'responsable.max' => 'El responsable no puede superar los 255 caracteres.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un valor numérico.',
            'monto.min' => 'El monto no puede ser negativo.',
        ]);
    }

    /**
     * Verifica que el usuario autenticado sea el propietario (created_by)
     * del proyecto. Si no lo es, retorna una redirección con error;
     * si todo está en orden, retorna null y se permite continuar.
     */
    private function verificarPropietario(Request $request, Proyecto $proyecto)
    {
        $usuario = $request->session()->get('usuario_autenticado');

        if (!$usuario || $proyecto->created_by != $usuario['id']) {
            return redirect('/proyectos')->with('error', 'No tienes permiso para modificar este proyecto porque no eres el propietario.');
        }

        return null;
    }
}
