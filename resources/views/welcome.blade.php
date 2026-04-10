<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Grupo Lozcam</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Poppins', sans-serif;
        }
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            background: linear-gradient(135deg, #ffffff, #e9f2ff);
        }
        .hero h1 {
            font-weight: 700;
            color: #0056b3;
        }
        .hero p {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }
        .btn-lozcam {
            border-radius: 10px;
            font-weight: 600;
            padding: 10px 25px;
        }
        .logo {
            width: 100px;
            height: auto;
            margin-bottom: 20px;
        }
        footer {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="hero">
        <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" class="logo">
        <h1>Bienvenido a <span style="color:#007bff;">Grupo Lozcam</span></h1>
        <p>Soluciones profesionales en construcción y gestión de obras.</p>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="#" class="btn btn-outline-primary btn-lozcam">Ver proyectos</a>
            <a href="#" class="btn btn-outline-success btn-lozcam">Contáctanos</a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lozcam">Ir al panel</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lozcam">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-warning text-white btn-lozcam">Crear cuenta</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <footer>
        <p>© {{ date('Y') }} Grupo Lozcam S.A.C. | Sistema desarrollado por Diego Paolo Robles Arrieta</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
