@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center text-primary">📊 Balance Financiero</h3>

    <div class="row">
        <!-- Total Ingresos -->
        <div class="col-md-6 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">💵 Total Ingresos (Aprobados SUNAT)</h5>
                    <h2 class="text-success">S/ {{ number_format($totalIngresos, 2) }}</h2>
                    <p class="text-muted">Pagos con estado_sunat: 'Aprobado' o 'Aceptado'</p>
                </div>
            </div>
        </div>

        <!-- Pagos Pendientes -->
        <div class="col-md-6 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h5 class="card-title text-warning">⏳ Pagos Pendientes</h5>
                    <h2 class="text-warning">{{ $pagosPendientes }}</h2>
                    <p class="text-muted">Pagos sin confirmar o en espera</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Total Pagos -->
        <div class="col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h5 class="card-title text-primary">📋 Total de Pagos</h5>
                    <h2 class="text-primary">{{ $totalPagos }}</h2>
                    <p class="text-muted">Cantidad total de registros en la tabla</p>
                </div>
            </div>
        </div>

        <!-- Pagos Aprobados -->
        <div class="col-md-6 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h5 class="card-title text-info">✅ Pagos Aprobados</h5>
                    <h2 class="text-info">{{ $pagosAprobados }}</h2>
                    <p class="text-muted">Pagos con estado: 'aprobado'</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver al panel principal</a>
    </div>
</div>
@endsection

