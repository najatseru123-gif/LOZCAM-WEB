@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 500px;">
    <h3 class="text-center mb-4">Restablecer contraseña</h3>

    {{-- Mensajes de error o éxito --}}
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    {{-- Formulario para restablecer contraseña --}}
    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')
        {{-- Token de recuperación --}}
        <input type="hidden" name="token" value="{{ $token ?? '' }}">
        {{-- Correo oculto --}}
        <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

        <div class="form-group mb-3">
            <label for="password">Nueva contraseña</label>
            <input type="password" class="form-control" name="password" placeholder="Mínimo 8 caracteres" required>
        </div>

        <div class="form-group mb-3">
            <label for="password_confirmation">Confirmar nueva contraseña</label>
            <input type="password" class="form-control" name="password_confirmation" placeholder="Repite tu contraseña" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Restablecer contraseña</button>
    </form>
</div>
@endsection

