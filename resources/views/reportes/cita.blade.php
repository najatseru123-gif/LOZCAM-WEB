@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow p-4 text-center">
        <h4>Agende una cita con nosotros</h4>

        <form action="{{ route('reportes.cita.guardar') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="fecha_cita">Fecha de Cita:</label>
<input type="date" name="fecha_cita" class="form-control" min="{{ date('Y-m-d') }}" required>
    </div>
    <div class="form-group">
        <label for="hora_cita">Hora de Cita:</label>
        <input type="time" name="hora_cita" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary mt-3">Guardar Cita</button>
</form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.querySelector('input[type="date"]');
            if(dateInput) {
                const today = new Date().toISOString().split('T')[0];
                dateInput.setAttribute('min', today);
            }
        });
        </script>
    </div>
</div>
@endsection

