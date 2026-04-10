@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Detalle del Proyecto: <strong>{{ $reporte->nombre_proyecto }}</strong></h3>

    <div class="card p-4 shadow-sm">
<p><strong>Cliente:</strong> {{ $reporte->usuario->nombre ?? 'Sin cliente' }}</p>
        <p><strong>Tipo de Proyecto:</strong> {{ $reporte->tipo_proyecto }}</p>
        <p><strong>Nombre Completo:</strong> {{ $reporte->nombre_completo }}</p>
        <p><strong>DNI / RUC:</strong> {{ $reporte->dni_ruc }}</p>
        <p><strong>Dirección:</strong> {{ $reporte->direccion }}</p>
        <p><strong>Teléfono:</strong> {{ $reporte->telefono }}</p>
        <p><strong>Cita programada por el cliente:</strong>
            {{ $reporte->fecha_cita ?? 'Sin cita registrada' }}
        </p>

        @if($reporte->archivo_topografico)
            <p><strong>Archivo Topográfico:</strong>
                <a href="{{ asset('storage/' . $reporte->archivo_topografico) }}" target="_blank">Ver Archivo</a>
            </p>
        @endif

        @if($reporte->comprobante_pago)
            <p><strong>Comprobante de Pago:</strong><br>
                <img src="{{ asset('storage/' . $reporte->comprobante_pago) }}" width="250">
            </p>
        @endif

        <p><strong>Estado:</strong> <span class="badge bg-warning">{{ $reporte->estado ?? 'Pendiente' }}</span></p>
    </div>

    <a href="{{ route('admin.solicitudes') }}" class="btn btn-secondary mt-3">Volver a Solicitudes</a>
</div>
@endsection
