@extends('layouts.app')

@section('content')
<div class="container mt-5">
    {{-- 🟩 Encabezado principal --}}
    <div class="alert alert-success text-center shadow-sm mb-4">
        <h3><i class="bi bi-speedometer2"></i> Panel del Administrador</h3>
        <p>Desde aquí puedes gestionar todo el sistema Lozcam:</p>
    </div>

    {{-- 🧭 Barra de navegación interna (pestañas del prototipo) --}}
    <div class="d-flex justify-content-center mb-4 flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i> Proyectos
        </a>
         <a href="{{ route('admin.empleados.pendientes') }}" class="btn btn-outline-warning w-100">
            <i class="bi bi-person-check"></i> Empleados Pendientes
        </a>
        <a href="{{ route('admin.balance') }}" class="btn btn-outline-success {{ request()->routeIs('admin.balance') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Balance
        </a>
        <a href="{{ route('admin.nomina') }}" class="btn btn-outline-warning {{ request()->routeIs('admin.nomina') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Nómina
        </a>
        <a href="{{ route('admin.clientes') }}" class="btn btn-outline-info {{ request()->routeIs('admin.clientes') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> Clientes
        </a>
         
    </div>

    {{-- ⚙️ Sección de gestiones principales --}}
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="text-success mb-3"><i class="bi bi-gear-fill"></i> Módulos del sistema</h5>
        <ul class="list-group">
    <a href="{{ route('usuarios.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-person-badge"></i> Gestión de Usuarios
    </a>
    

    <a href="{{ route('roles.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-shield-lock"></i> Gestión de Roles
    </a>

    <a href="{{ route('obras.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-building"></i> Gestión de Obras
    </a>

    <a href="{{ route('asignaciones.index') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-clipboard-check"></i> Gestión de Asignaciones
    </a>
            <li class="list-group-item">
            <a class="text-decoration-none text-dark d-flex justify-content-between align-items-center" 
               data-bs-toggle="collapse" href="#submenuReportes" role="button" aria-expanded="false" aria-controls="submenuReportes">
                Reportes
                <i class="bi bi-chevron-down"></i>
            </a>

            <div class="collapse mt-2" id="submenuReportes">
                <a href="{{ route('admin.solicitudes') }}" class="btn btn-outline-primary btn-sm w-100 mb-1">
                    Solicitudes de Proyectos
                </a>
                <a href="{{ route('admin.reportes') }}" class="btn btn-outline-dark btn-sm w-100">
                    Reportes del Sistema
                </a>
            </div>
        </li>
</ul>

    </div>

    {{-- 🧾 Tabla de proyectos como en el prototipo --}}
   <div class="card mt-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Historial de Proyectos a Realizar</h5>
    </div>
    <div class="card-body">
        <p class="text-muted">Visualiza los proyectos registrados, los equipos asignados y el estado de sus avances.</p>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Nombre del Proyecto</th>
                        <th>Equipo Encargado</th>
                        <th>Estado</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($obras as $obra)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $obra->nombre }}</td>
                            <td>
                                @if(!empty($obra->asignaciones) && $obra->asignaciones->count() > 0)
    {{ optional($obra->asignaciones->first()->usuario)->name ?? 'Sin asignar' }}
@else
    Sin asignar
@endif

                            </td>
                            <td>
                                @if($obra->estado == 'En ejecución')
                                    <span class="badge bg-warning text-dark">En ejecución</span>
                                @elseif($obra->estado == 'Completado')
                                    <span class="badge bg-success">Completado</span>
                                @else
                                    <span class="badge bg-secondary">{{ $obra->estado ?? 'Pendiente' }}</span>
                                @endif
                            </td>
                            <td>{{ $obra->fecha_inicio ?? '-' }}</td>
                            <td>{{ $obra->fecha_fin ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


    {{-- 📈 Secciones descriptivas del prototipo --}}
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="border rounded p-3 shadow-sm">
                <h5 class="text-success"><i class="bi bi-graph-up"></i> Balance General</h5>
                <p class="text-muted small">Visualiza ingresos, egresos y control de pagos.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="border rounded p-3 shadow-sm">
                <h5 class="text-warning"><i class="bi bi-person-gear"></i> Nómina y Pagos</h5>
                <p class="text-muted small">Consulta la nómina y desempeño de los empleados.</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="border rounded p-3 shadow-sm">
                <h5 class="text-info"><i class="bi bi-people-fill"></i> Clientes Registrados</h5>
                <p class="text-muted small">Monitorea los clientes y pagos de sus proyectos.</p>
            </div>
        </div>
    </div>
</div>
@endsection




