@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow p-4 text-center">
        <h3 class="fw-bold text-primary mb-4">Sube tu informe topográfico</h3>

        <form action="{{ route('reportes.guardarTopografia') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <input type="file" name="archivo_topografico" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success px-4">Continuar</button>
        </form>
    </div>
</div>
@endsection
