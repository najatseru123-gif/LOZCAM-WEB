@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%; border-radius: 15px;">
        
        {{-- 🖼️ Logo Lozcam --}}
        <div class="text-center mb-4">
            <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" 
                 class="img-fluid" style="max-width: 120px; border-radius: 10px;">
        </div>

        <h3 class="text-center mb-4 fw-bold">Iniciar sesión</h3>

        {{-- Formulario de inicio de sesión --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <input id="email" type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" 
                       required autocomplete="email" autofocus 
                       placeholder="Correo electrónico">
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3">
                <input id="password" type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autocomplete="current-password" 
                       placeholder="Contraseña">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-dark fw-bold">Acceder</button>
            </div>

            <div class="text-center mb-3">
                <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a><br>
                <a href="{{ route('register') }}">¿No tienes cuenta? Regístrate aquí</a>
            </div>
        </form>

        {{-- Botones sociales --}}
        <div class="d-grid gap-2">
            <a href="#" class="btn btn-primary">
                <img src="{{ asset('imagenes/facebook.png') }}" alt="" width="20" class="me-2">
                Continuar con Facebook
            </a>
            <a href="#" class="btn btn-danger">
                <img src="{{ asset('imagenes/google.png') }}" alt="" width="20" class="me-2">
                Continuar con Google
            </a>
        </div>
    </div>
</div>
@endsection

