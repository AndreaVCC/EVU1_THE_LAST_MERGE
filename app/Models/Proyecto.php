<?php

namespace App\Models;

use DateTimeInterface;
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

    /**
     * Formatea las fechas como Y-m-d al serializar a JSON (API),
     * en vez del formato ISO por defecto de Carbon.
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }
}
