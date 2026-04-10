@extends('layouts.empleado')

@section('content')
<div class="card p-4 shadow-sm text-center">
    <h4 class="text-primary mb-4"><i class="bi bi-cash-coin"></i> Pago de Nómina</h4>

    <div class="row">
        <div class="col-md-4">
            <h6>Desempeño del mes</h6>
            <div class="d-flex justify-content-center">
                <svg width="120" height="120" viewBox="0 0 32 32">
                    <circle r="16" cx="16" cy="16" fill="#f1f1f1"/>
                    <circle r="16" cx="16" cy="16"
                        fill="transparent" stroke="#0d6efd"
                        stroke-width="32" stroke-dasharray="{{ $pago['desempeno'] }} 100"
                        transform="rotate(-90) translate(-32)" />
                </svg>
            </div>
        </div>

        <div class="col-md-4">
            <h6>Aumento</h6>
            <p class="fs-4 text-success fw-bold">+ S/. {{ $pago['aumento'] }}</p>
        </div>

        <div class="col-md-4">
            <h6>Fecha de pago</h6>
            <div class="border rounded p-3">
                <p class="fw-bold mb-1">{{ $pago['fecha_pago'] }}</p>
                <p class="text-muted small">{{ $pago['estado'] }}</p>
            </div>
        </div>
    </div>

    <p class="mt-4 text-muted">En caso el pago haya sido efectuado, se notificará en este panel.</p>
</div>
@endsection
