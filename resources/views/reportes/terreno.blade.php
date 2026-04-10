@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h3>¿Tiene las medidas del terreno?</h3>

    <form action="{{ route('reportes.guardarMedidas') }}" method="POST">
        @csrf
        <input type="hidden" name="reporte_id" value="{{ session('reporte_id') }}">
        <button name="tiene_medidas" value="1" class="btn btn-success mx-2">Sí</button>
        <button name="tiene_medidas" value="0" class="btn btn-danger mx-2">No</button>
    </form>
</div>
@endsection

