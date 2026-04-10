@extends('layouts.admin')

@section('title', 'Tareas - ' . $proyecto->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Tareas del Proyecto: <strong>{{ $proyecto->nombre }}</strong></h3>
                <a href="{{ route('admin.proyectos.tareas.create', $proyecto) }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nueva Tarea
                </a>
            </div>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Asignado</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tareas as $tarea)
                                    <tr>
                                        <td>{{ $tarea->id }}</td>
                                        <td>{{ $tarea->nombre }}</td>
                                        <td>{{ $tarea->asignado->nombre ?? 'N/A' }}</td>
                                        <td>
                                            @if($tarea->completada)
                                                <span class="badge bg-success">Completada</span>
                                            @else
                                                <span class="badge bg-warning">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!$tarea->completada)
                                                <form method="POST" action="{{ route('admin.proyectos.tareas.complete', [$proyecto, $tarea]) }}" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Marcar como completada?')">
                                                        <i class="bi bi-check-lg"></i> Completar
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No hay tareas. Crea la primera.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $tareas->appends(request()->query())->links() }}
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.proyectos.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver a Proyectos
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
