@extends('layouts.app')
@section('content')
<h2>Editar Proyecto: {{ $proyecto->nombre }}</h2>
<form action="/proyectos/{{ $proyecto->id }}/actualizar" method="POST" class="bg-white p-4 border rounded">
    @csrf
    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" value="{{ $proyecto->nombre }}" class="form-control" required></div>
    <div class="mb-3"><label>Fecha de Inicio</label><input type="date" name="fecha_inicio" value="{{ $proyecto->fecha_inicio->format('Y-m-d') }}" class="form-control" required></div>
    <div class="mb-3"><label>Estado</label><input type="text" name="estado" value="{{ $proyecto->estado }}" class="form-control" required></div>
    <div class="mb-3"><label>Responsable</label><input type="text" name="responsable" value="{{ $proyecto->responsable }}" class="form-control" required></div>
    <div class="mb-3"><label>Monto</label><input type="number" name="monto" value="{{ $proyecto->monto }}" class="form-control" required></div>
    <button type="submit" class="btn btn-warning">Actualizar Proyecto</button>
    <a href="/proyectos" class="btn btn-secondary">Cancelar</a>
</form>
@endsection