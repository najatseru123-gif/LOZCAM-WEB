@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-semibold">Editar Usuario</h4>
            <a href="{{ route('usuarios.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ← Volver
            </a>
        </div>

        <div class="card-body bg-white">
            {{-- Mensajes de éxito o error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>¡Atención!</strong> Corrige los siguientes errores:<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario de edición --}}
            <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $usuario->nombre }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Rol</label>
                        <select name="rol" class="form-select" required>
                            <option value="">Seleccione un rol</option>
                            <option value="Administrador" {{ $usuario->rol == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                            <option value="Empleado" {{ $usuario->rol == 'Empleado' ? 'selected' : '' }}>Empleado</option>
                            <option value="Cliente" {{ $usuario->rol == 'Cliente' ? 'selected' : '' }}>Cliente</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nueva Contraseña (opcional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar en blanco si no se cambia">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Última actualización</label>
                    <input type="text" class="form-control bg-light" value="{{ now()->format('d/m/Y H:i') }}" readonly>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-warning px-4 fw-semibold shadow-sm">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
