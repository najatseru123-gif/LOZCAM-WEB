@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Usuarios Pendientes de Aprobación</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($pendientes->isEmpty())
        <div class="alert alert-info text-center">No hay usuarios pendientes por aprobar.</div>
    @else
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendientes as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>
                            <form action="{{ route('usuarios.aprobar', $usuario->id) }}" method="POST" class="d-flex justify-content-center">
                                @csrf
                                <select name="rol_id" class="form-select w-auto me-2" required>
                                    <option value="3">Encargado de Obra</option>
                                    <option value="2">Cliente</option>
                                    <option value="1">Administrador</option>
                                </select>
                                <button type="submit" class="btn btn-success btn-sm">Aprobar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

