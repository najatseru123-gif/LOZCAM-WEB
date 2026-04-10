@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Registro y Historial de Pagos</h2>

    {{-- Mensaje de confirmación --}}
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Formulario de registro de pago --}}
    <div class="card shadow p-4 mb-5">
        <h5>Registrar nuevo pago</h5>
        <form action="{{ route('reportes.pago.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Método de pago</label>
                <select name="metodo_pago" class="form-select" required>
                    <option value="" disabled selected>Seleccione un método</option>
                    <option value="Yape">Yape</option>
                    <option value="Plin">Plin</option>
                    <option value="Transferencia">Transferencia bancaria</option>
                    <option value="Efectivo">Efectivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Monto (S/)</label>
                <input type="number" name="monto" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>Número de operación</label>
                <input type="text" name="nro_operacion" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Voucher (imagen JPG o PNG)</label>
                <input type="file" name="archivo_voucher" class="form-control" accept="image/*" required>
            </div>
            <input type="hidden" name="proyecto_id" value="{{ $proyecto->id ?? 1 }}">


            <button type="submit" class="btn btn-success w-100">Enviar pago</button>
        </form>
    </div>

    {{-- Historial de pagos --}}
    <h5>Historial de pagos</h5>
    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr class="text-center">
                <th>Fecha</th>
                <th>Monto</th>
                <th>Método de Pago</th>
                <th>N° Operación</th>
                <th>Estado SUNAT</th>
                <th>Voucher</th>
                <th>Comprobante PDF</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pagos as $pago)
                <tr class="text-center align-middle">
                    <td>{{ $pago->created_at->format('d/m/Y H:i') }}</td>
                    <td>S/ {{ number_format($pago->monto, 2) }}</td>
                    <td>{{ $pago->metodo_pago ?? '-' }}</td>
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
                        @if($pago->hash_cdr)
                            <a href="{{ asset('comprobantes/comprobante_' . $pago->id . '.pdf') }}" target="_blank" class="btn btn-sm btn-outline-success">PDF</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Aún no hay pagos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
