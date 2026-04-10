@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">📋 Solicitudes de Proyectos</h2>

    <div class="card shadow p-4">
        <h5 class="mb-3">Lista de Solicitudes</h5>

        {{-- Mensajes de éxito o error --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($solicitudes->count() > 0)
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre del Proyecto</th>
                        <th>Cliente</th>
                        <th>Tipo de Proyecto</th>
                        <th>Fecha Citada</th>
                        <th>Estado</th>
                        <th>Voucher de Pago</th>
                        <th>Informe Topográfico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($solicitudes as $solicitud)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $solicitud->nombre_proyecto ?? 'Sin nombre' }}</td>
                        <td>{{ $solicitud->usuario->nombre ?? 'Sin cliente' }}</td>
                        <td>{{ $solicitud->tipo_proyecto }}</td>
                        <td>
                            {{ $solicitud->fecha_cita 
                                ? \Carbon\Carbon::parse($solicitud->fecha_cita)->format('d/m/Y') 
                                : 'No requiere cita' }}
                        </td>

                        {{-- Estado --}}
                        <td>
                            @if($solicitud->estado == 'Pendiente')
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @elseif($solicitud->estado == 'Cita Agendada')
                                <span class="badge bg-info text-dark">Cita Agendada</span>
                            @elseif($solicitud->estado == 'En desarrollo')
                                <span class="badge bg-secondary">En desarrollo</span>
                            @elseif($solicitud->estado == 'Confirmado')
                                <span class="badge bg-success">Confirmado</span>
                            @else
                                <span class="badge bg-dark">{{ $solicitud->estado }}</span>
                            @endif
                        </td>

                        {{-- Voucher de Pago --}}
                        <td>
                            @if($solicitud->pago && $solicitud->pago->archivo_voucher)
                                <a href="{{ asset('storage/' . $solicitud->pago->archivo_voucher) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-info">
                                    Ver Voucher
                                </a>
                            @else
                                <span class="badge bg-warning">Pendiente</span>
                            @endif
                        </td>

                        {{-- Informe Topográfico --}}
                        <td>
                            @if($solicitud->archivo_topografico)
                                <a href="{{ asset('storage/' . $solicitud->archivo_topografico) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-secondary">
                                    Ver Informe
                                </a>
                            @else
                                <span class="badge bg-warning">Pendiente</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td>
                            @if ($solicitud->estado !== 'En desarrollo')
                                <form action="{{ route('admin.confirmar', $solicitud->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        Confirmar Proyecto
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Confirmado ✓</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-secondary text-center">
                No hay solicitudes registradas por el momento.
            </div>
        @endif
    </div>
</div>
@endsection

