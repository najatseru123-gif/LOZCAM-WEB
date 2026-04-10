@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4">
        <div class="text-center mb-4">
            <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" width="120">
            <h3 class="mt-3 text-primary">Historial del Proyecto</h3>
            <h5 class="text-secondary">{{ $reporte->nombre_proyecto }}</h5>
        </div>

        {{-- 🔹 Progreso --}}
        <h5><i class="bi bi-bar-chart-line"></i> Progreso del Proyecto:</h5>
        <div class="progress mb-4" style="height: 25px;">
            <div class="progress-bar progress-bar-striped bg-success" role="progressbar" 
                style="width: {{ $progreso }}%;" aria-valuenow="{{ $progreso }}" 
                aria-valuemin="0" aria-valuemax="100">
                {{ $progreso }}%
            </div>
        </div>

        <div class="row">
            {{-- 📁 Historial de archivos --}}
            <div class="col-md-6">
                <h5><i class="bi bi-folder2-open"></i> Historial de archivos</h5>
                <ul class="list-group mb-4">
                    @foreach($archivos as $archivo)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ $archivo['ruta'] }}" target="_blank">{{ $archivo['nombre'] }}</a>
                            <i class="bi bi-file-earmark-text text-secondary"></i>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- 📞 Contactos --}}
            <div class="col-md-6">
                <h5><i class="bi bi-telephone"></i> Contacto con el equipo encargado</h5>
                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Rol</th>
                            <th>Nombre</th>
                            <th>Celular</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contactos as $contacto)
                            <tr>
                                <td>{{ $contacto['rol'] }}</td>
                                <td>{{ $contacto['nombre'] }}</td>
                                <td>{{ $contacto['telefono'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-center mt-4">
                    <h6 class="text-primary">
                        <i class="bi bi-whatsapp"></i> Grupo de WhatsApp del proyecto:
                    </h6>
                    <a href="{{ $grupoWhatsapp }}" class="btn btn-success mt-2" target="_blank">
                        <i class="bi bi-whatsapp"></i> Unirme al grupo
                    </a>
                </div>
            </div>
        </div>

        {{-- 🔙 Botón volver --}}
        <div class="text-center mt-4">
            <a href="{{ route('reportes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle"></i> Volver al panel de proyectos
            </a>
        </div>
    </div>
</div>
@endsection
