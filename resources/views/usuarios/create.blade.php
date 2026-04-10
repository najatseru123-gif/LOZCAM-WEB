@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4 px-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Registrar Nuevo Usuario</h4>
            <a href="{{ route('usuarios.index') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                ← Volver
            </a>
        </div>

        <div class="card-body bg-white">
            {{-- Mensajes de error --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>¡Atención!</strong> Por favor corrige los siguientes errores:<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario de registro --}}
            <form action="{{ route('usuarios.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ejemplo: Diego Robles" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
                    </div>
                    </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                    <label class="form-label fw-semibold">Rol</label>
                    <select name="rol_id" class="form-select" required>
                        <option value="">Seleccione un rol</option>
                                @foreach($roles as $rol)
                            <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                                @endforeach
                            </select>
                            </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="********" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Fecha de registro</label>
                    <input type="text" class="form-control bg-light" value="{{ now()->format('d/m/Y H:i') }}" readonly>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                        Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

