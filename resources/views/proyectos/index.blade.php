@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Listado de Proyectos</h2>
    <a href="/proyectos/crear" class="btn btn-success">Agregar Proyecto</a>
</div>

<div class="alert alert-info">
    Valor UF hoy ({{ $uf['fecha'] }}): <strong>${{ number_format($uf['valor'], 2, ',', '.') }}</strong>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($proyectos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nombre }}</td>
            <td>
                @if($p->estado == 'En progreso')
                <span class="badge bg-primary">{{ $p->estado }}</span>
                @elseif($p->estado == 'Pendiente')
                <span class="badge bg-warning text-dark">{{ $p->estado }}</span>
                @else
                <span class="badge bg-success">{{ $p->estado }}</span>
                @endif
            </td>
            <td>
                <a href="/proyectos/{{ $p->id }}" class="btn btn-sm btn-info text-white">Ver</a>
                @if(session('usuario_autenticado') && session('usuario_autenticado')['id'] == $p->created_by)
                <a href="/proyectos/{{ $p->id }}/editar" class="btn btn-sm btn-warning">Editar</a>
                <a href="/proyectos/{{ $p->id }}/eliminar" class="btn btn-sm btn-danger">Eliminar</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection