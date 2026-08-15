<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';

    protected $fillable = ['nombre', 'fecha_inicio', 'estado', 'responsable', 'monto', 'created_by'];

    protected $casts = ['fecha_inicio' => 'date'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }
}
