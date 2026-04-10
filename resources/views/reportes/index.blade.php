Prompt 3: "Reescribe la lógica de registro en RegisteredUserController para que sea infalible:

Elimina cualquier llamada a MustVerifyEmail o eventos que detengan el flujo por falta de correo.

Asegura que el rol_id se asigne correctamente (2 para cliente, 3 para empleado) y que el estado sea 'activo' por defecto para que el login sea inmediato.

Al finalizar el registro, haz que el sistema ejecute Auth::login($user) y redirija directamente al /dashboard sin pasar por pantallas de espera."@extends('layouts.app')

@section('content')
<div class="container mt-5">

    {{-- 💼 Encabezado del panel --}}
    <div class="alert alert-info text-center shadow-sm">
        <h3><i class="bi bi-bar-chart-fill"></i> Panel de Reportes</h3>
        <p>Bienvenido, <strong>{{ Auth::user()->name }}</strong>.</p>
        <p>Esta es la vista de reportes del cliente.</p>
    </div>

    {{-- 🧱 Sección principal (Buscar, listar y registrar proyecto) --}}
    <div class="card p-4 shadow mb-4">
        <div class="text-center mb-3">
            <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" width="100">
            <h4 class="mt-3">Bienvenido a <strong>LOZCAM S.A.C.</strong></h4>
        </div>

        {{-- 🔍 Buscador de proyectos --}}
        <form method="GET" action="{{ route('reportes.index') }}" class="input-group mb-3">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                class="form-control" 
                placeholder="🔍 Busca tus proyectos aquí..." 
                aria-label="Buscar proyecto">
            <button class="btn btn-outline-secondary" type="submit">
                <i class="bi bi-search"></i> Buscar
            </button>
        </form>

        {{-- 📂 Lista dinámica de proyectos --}}
        @if($reportes->count() > 0)
            <h5 class="mt-3"><i class="bi bi-folder2-open"></i> Tus proyectos:</h5>
            <div class="table-responsive mt-3">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nombre del Proyecto</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Fecha de Registro</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reportes as $index => $reporte)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $reporte->nombre_proyecto }}</td>
                                <td>{{ $reporte->tipo_proyecto }}</td>
                                <td>
                                    @if($reporte->estado == 'Completado')
                                        <span class="badge bg-success">{{ $reporte->estado }}</span>
                                    @elseif($reporte->estado == 'En ejecución')
                                        <span class="badge bg-warning text-dark">{{ $reporte->estado }}</span>
                                    @else
                                        <span class="badge bg-secondary">Pendiente</span>
                                    @endif
                                </td>
                                <td>{{ $reporte->created_at->format('d/m/Y') }}</td>
                                <td>
                                   
                                    <a href="{{ route('reportes.confirmacion', $reporte->id) }}" class="btn btn-sm btn-outline-info">
                                         <i class="bi bi-clock-history"></i> Historial del proyecto
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- 🧱 Mensaje si no hay proyectos --}}
            <div class="alert alert-secondary text-center mt-3">
                <p>No tienes ningún proyecto registrado.</p>
            </div>
        @endif

        {{-- 🧩 Botón de registrar nuevo proyecto --}}
        <div class="text-center mt-4">
            <a href="{{ route('reportes.create') }}" class="btn btn-primary px-4">
                <i class="bi bi-plus-circle"></i> Registrar nuevo proyecto
            </a>
        </div>
    </div>

    {{-- 📊 Panel de ejemplo adicional --}}
    <div class="card p-4 shadow">
        <h5><i class="bi bi-clipboard-data"></i> Ejemplo de tabla de reportes:</h5>
        <table class="table table-bordered mt-3 text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>      
                    <td>Reporte de prueba</td>
                    <td>Obra en ejecución al 75%</td>
                    <td>22/10/2025</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection

