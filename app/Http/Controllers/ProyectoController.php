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

        Proyecto::create([
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'estado' => $request->estado,
            'responsable' => $request->responsable,
            'monto' => $request->monto,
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
    public function edit($id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');
        return view('proyectos.edit', compact('proyecto'));
    }

    public function update(Request $request, $id)
    {
        $proyecto = Proyecto::find($id);

        if ($proyecto) {
            $proyecto->update([
                'nombre' => $request->nombre,
                'fecha_inicio' => $request->fecha_inicio,
                'estado' => $request->estado,
                'responsable' => $request->responsable,
                'monto' => $request->monto,
            ]);
        }

        return redirect('/proyectos')->with('success', 'Proyecto actualizado exitosamente.');
    }

    // Eliminar proyecto por ID (Muestra vista de confirmación y elimina)
    public function deleteConfirm($id)
    {
        $proyecto = Proyecto::find($id);

        if (!$proyecto) return redirect('/proyectos');
        return view('proyectos.delete', compact('proyecto'));
    }

    public function destroy($id)
    {
        Proyecto::where('id', $id)->delete();

        return redirect('/proyectos')->with('error', 'Proyecto eliminado.');
    }
}
