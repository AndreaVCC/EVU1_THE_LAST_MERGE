@extends('layouts.app')
@section('content')
<div class="card">
    <div class="card-header bg-dark text-white">
        <h3>Detalle del Proyecto: {{ $proyecto['nombre'] }}</h3>
    </div>
    <div class="card-body">
        <p><strong>ID:</strong> {{ $proyecto['id'] }}</p>
        <p><strong>Fecha de Inicio:</strong> {{ $proyecto['fecha_inicio'] }}</p>
        <p><strong>Estado:</strong> {{ $proyecto['estado'] }}</p>
        <p><strong>Responsable:</strong> {{ $proyecto['responsable'] }}</p>
        <p><strong>Monto:</strong> ${{ number_format($proyecto['monto'], 0, ',', '.') }}</p>
        <a href="/proyectos" class="btn btn-primary">Volver al listado</a>
    </div>
</div>
@endsection