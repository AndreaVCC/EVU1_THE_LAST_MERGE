@extends('layouts.app')
@section('content')
<div class="alert alert-danger text-center">
    <h3>¿Estás seguro de que deseas eliminar el proyecto "{{ $proyecto['nombre'] }}"?</h3>
    <p>Esta acción no se puede deshacer.</p>
    <form action="/proyectos/{{ $proyecto['id'] }}/eliminar" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Sí, Eliminar Definitivamente</button>
        <a href="/proyectos" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection