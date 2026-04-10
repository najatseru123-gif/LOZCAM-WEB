@extends('layouts.admin')

@section('title', 'Proyectos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h3>Proyectos</h3>
                    <a href="{{ route('admin.proyectos.create') }}" class="btn btn-primary">Nuevo Proyecto</a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Cliente</th>
                                    <th>Progreso</th>
                                    <th>WhatsApp</th>
                                    <th>Coordenadas</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proyectos as $proyecto)
                                    <tr>
                                        <td>{{ $proyecto->id }}</td>
                                        <td>{{ $proyecto->nombre }}</td>
                                        <td>{{ $proyecto->cliente->nombre ?? 'N/A' }}</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" style="width: {{ $proyecto->progreso }}%">
                                                    {{ number_format($proyecto->progreso, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $proyecto->whatsapp_link ? '<a href="'.$proyecto->whatsapp_link.'" target="_blank">Abrir</a>' : 'N/A' }}</td>
                                        <td>{{ $proyecto->latitud }}, {{ $proyecto->longitud }}</td>
                                        <td>
                                            <a href="{{ route('admin.proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">Editar</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">No hay proyectos</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $proyectos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
