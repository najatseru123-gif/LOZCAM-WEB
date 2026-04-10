@extends('layouts.empleado')

@section('content')
<div class="card p-4 shadow-sm">
    <h4 class="text-center text-primary mb-4"><i class="bi bi-building"></i> Proyecto Asignado</h4>

    <div class="mb-4 text-center">
        <h5 class="fw-bold">{{ $proyecto['nombre'] }}</h5>
    </div>

    <div class="row text-center mb-4">
        <div class="col-md-4">
            <h6>Barra de progreso</h6>
            <div class="progress mt-2" style="height: 25px;">
                <div class="progress-bar progress-bar-striped bg-success"
                    role="progressbar"
                    style="width: {{ $proyecto['progreso'] }}%;"
                    aria-valuenow="{{ $proyecto['progreso'] }}" aria-valuemin="0" aria-valuemax="100">
                    {{ $proyecto['progreso'] }}%
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <h6>Estado del proyecto</h6>
            <p class="mt-2">
                @if($proyecto['estado'] == 'Activo')
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-danger">No Activo</span>
                @endif
            </p>
        </div>
        <div class="col-md-4">
            <h6>Evidencias de avance</h6>
            <ul class="list-unstyled mt-2">
                @foreach($proyecto['evidencias'] as $evidencia)
                    <li><a href="#" class="text-decoration-none text-primary"><i class="bi bi-file-earmark-pdf"></i> {{ $evidencia['nombre'] }}</a></li>
                @endforeach
            </ul>
            <button class="btn btn-outline-primary btn-sm mt-2">
                <i class="bi bi-plus-circle"></i> Subir nueva evidencia
            </button>
        </div>
    </div>

    <p class="text-center text-muted small mt-3">
        Aquí el trabajador puede visualizar su proyecto asignado y subir evidencias de avance.
    </p>
</div>
@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lat = {{ json_encode($proyecto->latitud ?? -12.0464) }};
            const lng = {{ json_encode($proyecto->longitud ?? -77.0428) }};
            
            var map = L.map('mapa-proyecto-empleado').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            
            var marker = L.marker([lat, lng], {draggable: false}).addTo(map)
                .bindPopup('<b>Ubicación del Proyecto</b>').openPopup();
        });
    </script>
@endsection

<div class="row mb-4">
    <div class="col-md-12">
        <h6>Ubicación del Proyecto</h6>
        <div id="mapa-proyecto-empleado" style="height: 400px; border: 2px solid #dee2e6; border-radius: 0.375rem;"></div>
        <div class="text-center mt-3">
            <a href="https://www.google.com/maps?q={{ $proyecto->latitud }},{{ $proyecto->longitud }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-geo-alt"></i> Abrir en Google Maps
            </a>
        </div>
    </div>
</div>

@endsection
