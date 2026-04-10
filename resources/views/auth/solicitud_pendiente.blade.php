@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <div class="card shadow p-5">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Lozcam" width="80" class="mb-3">
        <h3 class="text-primary">Solicitud Enviada</h3>
        <p class="mt-3 text-muted">
            Tu registro como <strong>Encargado</strong> ha sido recibido correctamente.<br>
            Un administrador revisará tu solicitud y te notificará cuando sea aprobada.
        </p>

        <p class="text-secondary mt-3">
            Por favor, vuelve más tarde o revisa tu correo para confirmar la aprobación.
        </p>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="btn btn-danger mt-4">
            Cerrar sesión
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>
@endsection
