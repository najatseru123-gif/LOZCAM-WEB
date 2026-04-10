@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h2 class="fw-bold text-primary">Pago enviado correctamente</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <p class="mt-4">Tu comprobante fue recibido. El área administrativa verificará tu pago y te notificará por correo electrónico.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Volver al panel</a>
</div>
@endsection
