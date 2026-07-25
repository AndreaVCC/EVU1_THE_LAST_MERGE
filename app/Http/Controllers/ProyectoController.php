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
        $proyectos = Proyecto::obtenerEstaticos();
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
        $proyectos = Proyecto::obtenerEstaticos();
        $nuevoId = count($proyectos) > 0 ? max(array_column($proyectos, 'id')) + 1 : 1;
        
        $nuevoProyecto = [
            'id' => $nuevoId,
            'nombre' => $request->nombre,
            'fecha_inicio' => $request->fecha_inicio,
            'estado' => $request->estado,
            'responsable' => $request->responsable,
            'monto' => $request->monto
        ];
        
        $proyectos[] = $nuevoProyecto;
        Proyecto::guardarEstaticos($proyectos);
        
        return redirect('/proyectos')->with('success', 'Proyecto creado exitosamente.');
    }

    // Obtener un proyecto por ID
    public function show($id)
    {
        $proyectos = Proyecto::obtenerEstaticos();
        $proyecto = collect($proyectos)->firstWhere('id', $id);
        
        if(!$proyecto) return redirect('/proyectos');
        return view('proyectos.show', compact('proyecto'));
    }

    // Actualizar proyecto por ID (Muestra formulario y actualiza)
    public function edit($id)
    {
        $proyectos = Proyecto::obtenerEstaticos();
        $proyecto = collect($proyectos)->firstWhere('id', $id);
        
        if(!$proyecto) return redirect('/proyectos');
        return view('proyectos.edit', compact('proyecto'));
    }

    public function update(Request $request, $id)
    {
        $proyectos = Proyecto::obtenerEstaticos();
        foreach ($proyectos as $key => $p) {
            if ($p['id'] == $id) {
                $proyectos[$key]['nombre'] = $request->nombre;
                $proyectos[$key]['fecha_inicio'] = $request->fecha_inicio;
                $proyectos[$key]['estado'] = $request->estado;
                $proyectos[$key]['responsable'] = $request->responsable;
                $proyectos[$key]['monto'] = $request->monto;
            }
        }
        Proyecto::guardarEstaticos($proyectos);
        return redirect('/proyectos')->with('success', 'Proyecto actualizado exitosamente.');
    }

    // Eliminar proyecto por ID (Muestra vista de confirmación y elimina)
    public function deleteConfirm($id)
    {
        $proyectos = Proyecto::obtenerEstaticos();
        $proyecto = collect($proyectos)->firstWhere('id', $id);
        
        if(!$proyecto) return redirect('/proyectos');
        return view('proyectos.delete', compact('proyecto'));
    }

    public function destroy($id)
    {
        $proyectos = Proyecto::obtenerEstaticos();
        $proyectosFiltrados = array_filter($proyectos, function($p) use ($id) {
            return $p['id'] != $id;
        });
        
        Proyecto::guardarEstaticos(array_values($proyectosFiltrados));
        return redirect('/proyectos')->with('error', 'Proyecto eliminado.');
    }
}