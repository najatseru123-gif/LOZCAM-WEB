@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120" alt="Logo Lozcam">
        <h3>Panel del Administrador - Balance General</h3>
        <p class="text-muted">Monitoreo de ingresos y egresos de la empresa</p>
    </div>

    <div class="row">
        <div class="col-md-6 text-center">
            <h5><i class="bi bi-graph-up-arrow"></i> Balance general</h5>
            <canvas id="balanceChart"></canvas>
        </div>
        <div class="col-md-6 text-center">
            <h5><i class="bi bi-pie-chart-fill"></i> Ingresos de la empresa</h5>
            <canvas id="ingresosChart"></canvas>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver al panel principal</a>
    </div>
</div>

{{-- 📊 Scripts de Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx1 = document.getElementById('balanceChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: ['Enero','Febrero','Marzo','Abril','Mayo'],
        datasets: [{
            label: 'Balance',
            data: [5000, 7000, 6500, 9000, 11000],
            borderColor: 'green',
            fill: false
        }]
    }
});

const ctx2 = document.getElementById('ingresosChart').getContext('2d');
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: ['Mejoras en plazos', 'Cargos extra', 'Aumento costos', 'Renuncia de trabajadores'],
        datasets: [{
            data: [35, 25, 30, 10],
            backgroundColor: ['#198754','#0d6efd','#ffc107','#dc3545']
        }]
    }
});
</script>
@endsection
