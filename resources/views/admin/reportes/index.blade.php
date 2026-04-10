@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center text-primary">💰 Reporte de Pagos</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>N° Operación</th>
                    <th>Monto</th>
                    <th>Método de Pago</th>
                    <th>Fecha de Pago</th>
                    <th>Estado</th>
                    <th>Estado SUNAT</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagos as $pago)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pago->cliente->name ?? 'Sin cliente' }}</td>
                    <td>{{ $pago->nro_operacion ?? '—' }}</td>
                    <td>S/ {{ number_format($pago->monto, 2) }}</td>
                    <td>{{ $pago->metodo_pago ?? '—' }}</td>
                    <td>{{ $pago->fecha_pago ? \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') : '—' }}</td>
                    <td>
                        @if($pago->estado == 'aprobado')
                            <span class="badge bg-success">Aprobado</span>
                        @elseif($pago->estado == 'pendiente')
                            <span class="badge bg-warning">Pendiente</span>
                        @elseif($pago->estado == 'rechazado')
                            <span class="badge bg-danger">Rechazado</span>
                        @else
                            <span class="badge bg-secondary">{{ $pago->estado ?? '—' }}</span>
                        @endif
                    </td>
                    <td>
                        @if($pago->estado_sunat == 'Aprobado')
                            <span class="badge bg-success">Aprobado</span>
                        @elseif($pago->estado_sunat == 'Error')
                            <span class="badge bg-danger">Error</span>
                        @else
                            <span class="badge bg-secondary">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-muted">No hay pagos registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

