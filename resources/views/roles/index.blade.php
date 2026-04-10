@extends('layouts.app')

@section('content')
<div class="container-fluid px-5 mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Gestión de Roles</h4>
            <a href="{{ route('roles.create') }}" class="btn btn-success btn-sm fw-bold">
                + Nuevo Rol
            </a>
        </div>

        <div class="card-body bg-white">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 5%;">ID</th>
                            <th style="width: 20%;">Nombre</th>
                            <th style="width: 35%;">Descripción</th>
                            <th style="width: 20%;">Fecha de Creación</th>
                            <th style="width: 20%;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $rol)
                            <tr>
                                <td>{{ $rol->id }}</td>
                                <td class="fw-semibold">{{ $rol->nombre }}</td>
                                <td>{{ $rol->descripcion ?? '—' }}</td>
                                <td>
                                    {{ $rol->created_at ? $rol->created_at->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('roles.edit', $rol->id) }}" class="btn btn-warning btn-sm">
                                            ✏️ Editar
                                        </a>
                                        <form action="{{ route('roles.destroy', $rol->id) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este rol definitivamente?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4">
                                    No se han registrado roles aún.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="text-center mt-4 text-muted">
        <hr>
        <small>© {{ date('Y') }} Sistema Lozcam — Todos los derechos reservados.</small>
    </footer>
</div>
@endsection



