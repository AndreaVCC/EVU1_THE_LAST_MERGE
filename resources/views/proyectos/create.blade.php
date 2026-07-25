@extends('layouts.app')
@section('content')
<h2>Crear Nuevo Proyecto</h2>
<form action="/proyectos/crear" method="POST" class="bg-white p-4 border rounded">
    @csrf
    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
    <div class="mb-3"><label>Fecha de Inicio</label><input type="date" name="fecha_inicio" class="form-control" required></div>
    <div class="mb-3"><label>Estado</label><input type="text" name="estado" class="form-control" required></div>
    <div class="mb-3"><label>Responsable</label><input type="text" name="responsable" class="form-control" required></div>
    <div class="mb-3"><label>Monto</label><input type="number" name="monto" class="form-control" required></div>
    <button type="submit" class="btn btn-success">Guardar Proyecto</button>
    <a href="/proyectos" class="btn btn-secondary">Cancelar</a>
</form>
@endsection