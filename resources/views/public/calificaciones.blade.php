<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificaciones - Grupo Lozcam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .star {
            color: gold;
            font-size: 1.2rem;
        }
        .review-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: white;
            padding: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body class="bg-light">
    {{-- 🔹 Barra superior --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('public.index') }}">
                <img src="{{ asset('img/logo_lozcam.png') }}" alt="Logo Lozcam" width="45" class="me-2">
                <strong>Grupo Lozcam</strong>
            </a>

            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-primary">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    {{-- 🔸 Contenido principal --}}
    <div class="container text-center py-5">
        <h2 class="text-primary fw-bold mb-4">Calificaciones</h2>

        <div class="mx-auto" style="max-width: 700px;">
            {{-- Reseña 1 --}}
            <div class="review-card shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('img/user1.png') }}" alt="Usuario" width="50" class="me-3 rounded-circle">
                    <div>
                        <div class="text-warning">
                            ★★★★★
                        </div>
                        <p class="text-muted mb-0"><small>Excelente servicio y puntualidad en la entrega de la obra.</small></p>
                    </div>
                </div>
            </div>

            {{-- Reseña 2 --}}
            <div class="review-card shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('img/user2.png') }}" alt="Usuario" width="50" class="me-3 rounded-circle">
                    <div>
                        <div class="text-warning">
                            ★★★★★
                        </div>
                        <p class="text-muted mb-0"><small>Personal altamente capacitado, los recomiendo totalmente.</small></p>
                    </div>
                </div>
            </div>

            {{-- Reseña 3 --}}
            <div class="review-card shadow-sm">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('img/user3.png') }}" alt="Usuario" width="50" class="me-3 rounded-circle">
                    <div>
                        <div class="text-warning">
                            ★★★★☆
                        </div>
                        <p class="text-muted mb-0"><small>Buen trabajo, aunque la entrega tuvo un pequeño retraso.</small></p>
                    </div>
                </div>
            </div>

            {{-- Botón para nueva reseña --}}
            <div class="mt-3">
                <button class="btn btn-outline-secondary rounded-circle" title="Agregar calificación">+</button>
            </div>

            {{-- Botón volver --}}
            <div class="mt-4">
                <a href="{{ route('public.index') }}" class="btn btn-outline-secondary">← Volver al menú principal</a>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted mt-5 mb-3">
        © 2025 Grupo Lozcam - Sistema de Gestión de Obras
    </footer>
</body>
</html>
