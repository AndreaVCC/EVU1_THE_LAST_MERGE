<?php

namespace App\Services;

class UfService
{
    /**
     * SIMULACIÓN DE SERVICIO EXTERNO
     * 
     * Se implementa bajo el "Patrón de Servicio" (Service Pattern). En lugar de 
     * escribir esta lógica dentro del Controlador, se encapsula en una clase 
     * independiente dentro del directorio /Services. 
     * 
     * Esto cumple con dos propósitos clave:
     * 1. Reutilización: El componente puede ser llamado desde cualquier otro controlador.
     * 2. Separación de Responsabilidades (SRP): Mantiene los controladores limpios,
     *    delegando el consumo (o simulación) de la API externa a esta clase dedicada.
     */
    public function obtenerUfDelDia($fecha = null)
    {
        // Si no envían fecha, usamos la de hoy
        $fechaConsulta = $fecha ? $fecha : date('Y-m-d');

        // Simulamos un valor aleatorio de la UF entre 37000 y 38000
        $valorUfSimulado = rand(37000, 38000) + (rand(0, 99) / 100);

        return [
            'fecha' => $fechaConsulta,
            'valor' => $valorUfSimulado
        ];
    }
}
