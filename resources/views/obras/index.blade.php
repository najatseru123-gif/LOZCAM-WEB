@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Gestión de Obras</h3>
        <a href="{{ route('obras.create') }}" class="btn btn-primary">+ Nueva Obra</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Supervisor</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Presupuesto</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($obras as $obra)
                <tr>
                    <td>{{ $obra->id }}</td>
                    <td>{{ $obra->nombre }}</td>
                    <td>{{ $obra->usuario->nombre ?? 'Sin asignar' }}</td>
                    <td>{{ $obra->fecha_inicio }}</td>
                    <td>{{ $obra->fecha_fin ?? '-' }}</td>
                    @if($obra->asignaciones->count() > 0)
                    <td>{{ $obra->asignaciones->first()->usuario->name }}</td>
@else
    <td>Sin asignar</td>
@endif

                    <td>{{ $obra->estado }}</td>
                    <td>
                        <a href="{{ route('obras.edit', $obra) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('obras.destroy', $obra) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta obra?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
