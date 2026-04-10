
@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Panel de Control - Pagos</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="card shadow p-3">
        <table class="table table-hover table-bordered">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Monto (S/)</th>
                    <th>N° Operación</th>
                    <th>Estado SUNAT</th>
                    <th>Voucher</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pagos as $pago)
                    <tr class="text-center align-middle">
                        <td>{{ $pago->id }}</td>
                        <td>{{ $pago->cliente->name ?? 'No asignado' }}</td>
                        <td>{{ number_format($pago->monto, 2) }}</td>
                        <td>{{ $pago->nro_operacion }}</td>
                        <td>
                            <span class="badge bg-{{ $pago->estado_sunat == 'Aprobado' ? 'success' : ($pago->estado_sunat == 'Rechazado' ? 'danger' : 'warning') }}">
                                {{ $pago->estado_sunat }}
                            </span>
                        </td>
                        <td>
                            @if($pago->archivo_voucher)
                                <a href="{{ asset('storage/' . $pago->archivo_voucher) }}" target="_blank" class="btn btn-sm btn-outline-primary">Ver</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($pago->estado_sunat == 'Pendiente')
                                <a href="{{ route('admin.pagos.validar', $pago->id) }}" class="btn btn-success btn-sm">Validar y generar PDF</a>
                            @else
                                <a href="{{ asset('comprobantes/comprobante_' . $pago->id . '.pdf') }}" target="_blank" class="btn btn-outline-success btn-sm">Ver PDF</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
