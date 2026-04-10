@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" width="120">
        <h3>Historial de Clientes</h3>
        <p class="text-muted">Visualiza los estados de pago de los clientes</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark text-center">
                <tr>
                    <th>Nombre del cliente</th>
                    <th>Proyecto</th>
                    <th>N° de pagos</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente['nombre'] }}</td>
                    <td>{{ $cliente['proyecto'] }}</td>
                    <td class="text-center">{{ $cliente['pagos'] }}</td>
                    <td>{{ $cliente['estado'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@endsection
