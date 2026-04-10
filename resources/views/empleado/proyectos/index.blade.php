@extends('layouts.empleado')

@section('title', 'Mis Proyectos')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="bi bi-list-task text-primary"></i> Mis Proyectos Asignados</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($proyectos->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-building-check display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">No tienes proyectos asignados aún</h4>
                    <p class="text-muted">Cuando se te asigne un proyecto aparecerá aquí.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($proyectos as $proyecto)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $proyecto->nombre }}</h5>
                                    <p class="card-text small text-muted">{{ Str::limit($proyecto->descripcion ?? '', 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">
                                            <i class="bi bi-people"></i> {{ $proyecto->tareas->where('asignado_a', auth()->id())->count() }} tareas
                                        </small>
                                        <span class="badge bg-{{ $proyecto->progreso > 75 ? 'success' : ($proyecto->progreso > 50 ? 'warning' : 'danger') }}">
                                            {{ number_format($proyecto->progreso, 1) }}%
                                        </span>
                                    </div>
                                    <a href="{{ route('empleado.proyectos.show', $proyecto) }}" class="btn btn-primary w-100">
                                        <i class="bi bi-eye"></i> Ver Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
