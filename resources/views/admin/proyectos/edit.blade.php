@extends('layouts.admin')

@section('title', 'Editar Proyecto')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Editar Proyecto</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.proyectos.update', $proyecto) }}">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nombre *</label>
                                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $proyecto->nombre) }}" required>
                                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cliente *</label>
                                    <select name="cliente_id" class="form-control @error('cliente_id') is-invalid @enderror" required>
                                        <option value="">Seleccionar cliente</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id }}" {{ old('cliente_id', $proyecto->cliente_id) == $cliente->id ? 'selected' : '' }}>{{ $cliente->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">WhatsApp Link</label>
                                    <input type="url" name="whatsapp_link" class="form-control @error('whatsapp_link') is-invalid @enderror" value="{{ old('whatsapp_link', $proyecto->whatsapp_link) }}">
                                    @error('whatsapp_link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Latitud</label>
                                    <input type="number" step="any" name="latitud" class="form-control @error('latitud') is-invalid @enderror" value="{{ old('latitud', $proyecto->latitud) }}">
                                    @error('latitud') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Longitud</label>
                                    <input type="number" step="any" name="longitud" class="form-control @error('longitud') is-invalid @enderror" value="{{ old('longitud', $proyecto->longitud) }}">
                                    @error('longitud') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <a href="{{ route('admin.proyectos.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar Proyecto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var map = L.map('mapa-proyecto').setView({{ $proyecto->latitud ?? -12.0464 }}, {{ $proyecto->longitud ?? -77.0428 }}, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            var marker = L.marker([{{ $proyecto->latitud ?? -12.0464 }}, {{ $proyecto->longitud ?? -77.0428 }}]).addTo(map);

            map.on('click', function(e) {
                var lat = e.latlng.lat.toFixed(8);
                var lng = e.latlng.lng.toFixed(8);
                document.querySelector('input[name="latitud"]').value = lat;
                document.querySelector('input[name="longitud"]').value = lng;

                map.removeLayer(marker);
                marker = L.marker(e.latlng).addTo(map);
            });
        });
    </script>
@endsection

<div class="row mb-4">
    <div class="col-12">
        <label class="form-label">Mapa - Haz clic para seleccionar ubicación</label>
        <div id="mapa-proyecto" style="height: 400px; width: 100%; border: 2px solid #dee2e6; border-radius: 0.375rem;"></div>
    </div>
</div>

@endsection
