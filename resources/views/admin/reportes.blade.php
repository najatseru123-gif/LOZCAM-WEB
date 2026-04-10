@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center text-primary">📁 Reportes del Sistema</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nombre del Proyecto</th>
                    <th>Cliente</th>
                    <th>Dirección</th>
                    <th>Tipo</th>
                    <th>Fecha Citada por el cliente </th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportes as $reporte)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $reporte->nombre_proyecto }}</td>
                    <td>{{ $reporte->nombre_completo }}</td>
                    <td>{{ $reporte->direccion }}</td>
                    <td>{{ $reporte->tipo_proyecto }}</td>
                    <td>{{ $reporte->fecha_cita ?? '—' }}</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-info">Ver Detalle</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted">No hay reportes registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
