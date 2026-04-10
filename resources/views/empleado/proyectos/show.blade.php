@extends('layouts.empleado')

@section('title', $proyecto->nombre)

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('empleado.proyectos.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
        <h2>{{ $proyecto->nombre }}</h2>
    </div>

    {{-- WhatsApp Button if exists --}}
    @if($proyecto->whatsapp_link)
        <div class="position-sticky" style="top: 100px; z-index: 1020;">
            <a href="{{ $proyecto->whatsapp_link }}" target="_blank" class="btn btn-success btn-lg shadow floating-whatsapp">
                <i class="bi bi-whatsapp"></i> Contactar Coordinador
            </a>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Descripción --}}
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="bi bi-card-text"></i> Descripción del Proyecto</h5>
                </div>
                <div class="card-body">
                    <p>{{ $proyecto->descripcion ?? 'Sin descripción' }}</p>
                </div>
            </div>

            {{-- Tareas Asignadas --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5><i class="bi bi-check2-square"></i> Mis Tareas ({{ $misTareas->count() }})</h5>
                    <span class="badge bg-success">{{ number_format($progresoPersonal, 1) }}%</span>
                </div>
                <div class="card-body">
                    @forelse($misTareas as $tarea)
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <div class="me-3">
                                @if($tarea->completada)
                                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                                @else
                                    <i class="bi bi-clock-fill text-warning fs-1"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6>{{ $tarea->nombre }}</h6>
                                <small class="text-muted">Asignada por Admin</small>
                            </div>
                            @if($tarea->completada)
                                <span class="badge bg-success">Completada</span>
                            @else
                                <span class="badge bg-warning">Pendiente</span>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-list-check display-6 text-muted"></i>
                            <p class="text-muted">No tienes tareas asignadas en este proyecto</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Mapa --}}
            <div class="card">
                <div class="card-header">
                    <h6><i class="bi bi-geo-alt"></i> Ubicación</h6>
                </div>
                <div class="card-body p-0">
                    <div id="mapa-proyecto" style="height: 300px;"></div>
                </div>
                <div class="card-footer text-center">
                    <a href="https://www.google.com/maps?q={{ $proyecto->latitud }},{{ $proyecto->longitud }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-geo-alt"></i> Google Maps
                    </a>
                </div>
            </div>

            {{-- Progreso --}}
            <div class="card">
                <div class="card-body text-center">
                    <h5>{{ number_format($proyecto->progreso, 1) }}%</h5>
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" style="width: {{ $proyecto->progreso }}%"></div>
                    </div>
                    <small>Progreso del proyecto</small>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const lat = {{ json_encode($proyecto->latitud ?? -12.0464) }};
        const lng = {{ json_encode($proyecto->longitud ?? -77.0428) }};
        var map = L.map('mapa-proyecto').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup('Ubicación del Proyecto');
    </script>
@endsection
@endsection
