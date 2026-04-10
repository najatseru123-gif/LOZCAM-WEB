<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuestros Proyectos - Grupo Lozcam</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }

        /* Navbar */
        .navbar {
            background-color: #003A70;
            border-bottom: 3px solid #F7931E;
        }

        .navbar-brand strong {
            color: #F7931E;
        }

        .btn-outline-light {
            border-color: #F7931E;
            color: #F7931E;
        }

        .btn-outline-light:hover {
            background-color: #F7931E;
            color: #fff;
        }

        /* Hero */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('{{ asset('imagenes/fondo_proyectos.jpg') }}') center/cover no-repeat;
            color: #fff;
            padding: 120px 0;
            text-align: center;
        }

        .hero h1 {
            font-weight: 700;
            color: #F7931E;
        }

        /* Tarjetas */
        .project-card {
            border: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        .card-body h5 {
            color: #003A70;
            font-weight: 700;
        }

        footer {
            background-color: #111;
            color: #ccc;
            text-align: center;
            padding: 25px 0;
            border-top: 3px solid #F7931E;
        }

        footer a {
            color: #F7931E;
            text-decoration: none;
        }

        footer a:hover {
            color: #fff;
        }

        /* Botón volver */
        .btn-back {
            border-color: #003A70;
            color: #003A70;
        }

        .btn-back:hover {
            background-color: #003A70;
            color: #fff;
        }
    </style>
</head>

<body>

    {{-- 🔹 NAVBAR --}}
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('public.index') }}">
                <img src="{{ asset('imagenes/lozcam.jpg') }}" alt="Logo Lozcam" width="45" class="me-2 rounded">
                <strong>Grupo Lozcam</strong>
            </a>

            <div class="ms-auto d-flex gap-2">
                {{-- 🔸 Botón Registrar --}}
                <a href="{{ route('register') }}" class="btn btn-outline-light">Registrarse</a>
                {{-- 🔸 Botón Iniciar sesión --}}
                <a href="{{ route('login') }}" class="btn btn-outline-light">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    {{-- 🔹 HERO --}}
    <section class="hero">
        <div class="container">
            <h1>Nuestros Proyectos</h1>
            <p class="lead">Conoce algunos de nuestros trabajos en construcción, ingeniería y diseño realizados en Huancayo y otras ciudades del Perú.</p>
        </div>
    </section>

    {{-- 🔹 GALERÍA DE PROYECTOS --}}
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card project-card">
                    <img src="{{ asset('imagenes/proyecto1.jpg') }}" class="card-img-top" alt="Proyecto 1">
                    <div class="card-body">
                        <h5>Edificio Corporativo</h5>
                        <p>Diseño y construcción moderna para oficinas en el centro de Huancayo.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card project-card">
                    <img src="{{ asset('imagenes/proyecto2.jpg') }}" class="card-img-top" alt="Proyecto 2">
                    <div class="card-body">
                        <h5>Centro Comercial</h5>
                        <p>Infraestructura sostenible con diseño arquitectónico de vanguardia.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card project-card">
                    <img src="{{ asset('imagenes/proyecto3.jpg') }}" class="card-img-top" alt="Proyecto 3">
                    <div class="card-body">
                        <h5>Residencial Lozcam</h5>
                        <p>Urbanización con acabados de alta calidad y seguridad para las familias.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 BOTÓN VOLVER AL INICIO --}}
    <div class="text-center my-5">
        <a href="{{ route('public.index') }}" class="btn btn-back px-4 py-2 fw-bold">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>
    </div>

    {{-- 🔹 FOOTER --}}
    <footer>
        © 2025 Grupo Lozcam S.A.C. | Desarrollado por Diego Paolo Robles Arrieta
    </footer>

</body>
</html>

