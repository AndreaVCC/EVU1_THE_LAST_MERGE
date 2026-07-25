<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class Proyecto extends Model
{
    protected $fillable = ['id', 'nombre', 'fecha_inicio', 'estado', 'responsable', 'monto'];

    public static function obtenerEstaticos()
    {
        if (!Session::has('proyectos_estaticos')) {
            Session::put('proyectos_estaticos', [
                ['id' => 1, 'nombre' => 'Sistema ERP', 'fecha_inicio' => '2026-07-20', 'estado' => 'En progreso', 'responsable' => 'Andrea Carreño', 'monto' => 1500000],
                ['id' => 2, 'nombre' => 'App Móvil', 'fecha_inicio' => '2026-08-01', 'estado' => 'Pendiente', 'responsable' => 'Juan Pérez', 'monto' => 800000],
            ]);
        }
        return Session::get('proyectos_estaticos');
    }

    public static function guardarEstaticos($datos)
    {
        Session::put('proyectos_estaticos', $datos);
    }
}
