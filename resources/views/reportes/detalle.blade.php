@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3 text-center">📄 Detalle de la Solicitud</h2>

    <div class="card shadow p-4">
        {{-- =============================== --}}
        {{-- 📋 DATOS DEL PROYECTO --}}
        {{-- =============================== --}}
        <h4><strong>Proyecto:</strong> {{ $reporte->nombre_proyecto }}</h4>
        <p><strong>Tipo:</strong> {{ $reporte->tipo_proyecto }}</p>
        <p><strong>Cliente:</strong> {{ $reporte->usuario->name ?? 'No registrado' }}</p>
        <p><strong>Correo:</strong> {{ $reporte->usuario->email ?? 'Sin correo' }}</p>
        <p><strong>Teléfono:</strong> {{ $reporte->telefono ?? '—' }}</p>
        <p><strong>Dirección:</strong> {{ $reporte->direccion ?? '—' }}</p>
        <p><strong>Estado:</strong> 
            @if($reporte->estado == 'Confirmado')
                <span class="badge bg-success">Confirmado</span>
            @elseif($reporte->estado == 'Pendiente')
                <span class="badge bg-warning text-dark">Pendiente</span>
            @else
                <span class="badge bg-secondary">{{ $reporte->estado ?? '—' }}</span>
            @endif
        </p>

        @if($reporte->fecha_cita)
            <p><strong>Cita Programada:</strong> 
                {{ \Carbon\Carbon::parse($reporte->fecha_cita)->format('d/m/Y') }}
            </p>
        @endif

        {{-- =============================== --}}
        {{-- 💰 PAGOS DEL CLIENTE --}}
        {{-- =============================== --}}
        @if(isset($pagos) && $pagos->count() > 0)
            <div class="card mt-4 shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-cash-coin"></i> Pagos del Cliente
                    </h5>
                    <span class="badge bg-light text-dark">{{ $pagos->count() }} registro(s)</span>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Monto (S/)</th>
                                <th>N° Operación</th>
                                <th>Estado SUNAT</th>
                                <th>Voucher</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pagos as $pago)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ number_format($pago->monto, 2) }}</td>
                                    <td>{{ $pago->nro_operacion ?? '—' }}</td>
                                    <td>
                                        @if($pago->estado_sunat == 'pendiente')
                                            <span class="badge bg-warning text-dark">Pendiente</span>
                                        @elseif($pago->estado_sunat == 'Aprobado' || $pago->estado_sunat == 'validado')
                                            <span class="badge bg-success">Aprobado</span>
                                        @elseif($pago->estado_sunat == 'Rechazado')
                                            <span class="badge bg-danger">Rechazado</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $pago->estado_sunat ?? 'Sin estado' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($pago->archivo_voucher)
                                            <a href="{{ asset('storage/' . $pago->archivo_voucher) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                Ver Voucher
                                            </a>
                                        @else
                                            <span class="text-muted">Sin archivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $pago->created_at ? $pago->created_at->format('d/m/Y H:i') : '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-secondary mt-4 text-center">
                <p>No hay pagos registrados para este cliente o proyecto.</p>
            </div>
        @endif

        {{-- =============================== --}}
        {{-- ✅ CONFIRMAR PROYECTO (solo si pendiente) --}}
        {{-- =============================== --}}
        @if($reporte->estado == 'Pendiente')
            <div class="text-center mt-4">
                <form action="{{ route('admin.confirmarProyecto', $reporte->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle"></i> Confirmar Proyecto
                    </button>
                </form>
            </div>
        @endif

        {{-- =============================== --}}
        {{-- 🔙 BOTÓN VOLVER --}}
        {{-- =============================== --}}
        <hr>
        <div class="text-center">
            <a href="{{ route('admin.solicitudes') }}" class="btn btn-secondary">
                ⬅ Volver
            </a>
        </div>
    </div>
</div>
@endsection


