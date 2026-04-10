<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Quiénes Somos? - Grupo Lozcam</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        /* 🔹 NAVBAR */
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

        /* 🔸 HERO SECCIÓN */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('{{ asset('imagenes/fondo_contacto.jpg') }}') center/cover no-repeat;
            color: #fff;
            text-align: center;
            padding: 120px 20px;
        }

        .hero h1 {
            color: #F7931E;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 750px;
            margin: 0 auto;
        }

        /* 🔸 QUIÉNES SOMOS */
        .info-section {
            padding: 80px 0;
            background-color: #ffffff;
        }

        .info-section h2 {
            color: #003A70;
            font-weight: 700;
        }

        .info-section p {
            color: #555;
            max-width: 850px;
            margin: 0 auto;
            font-size: 1.1rem;
        }

        /* 🔸 MAPA */
        .map-card {
            border: none;
            border-top: 3px solid #F7931E;
        }

        /* 🔸 SECCIÓN CONTACTO */
        .contact-section {
            background: linear-gradient(135deg, #003A70, #001F40);
            color: white;
            padding: 70px 0;
        }

        .contact-section h3 {
            color: #F7931E;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .contact-info p {
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .contact-info i {
            color: #F7931E;
            margin-right: 8px;
        }

        .btn-contact {
            background-color: #F7931E;
            color: #003A70;
            font-weight: 600;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-contact:hover {
            background-color: #fff;
            color: #003A70;
        }

        /* 🔸 FOOTER */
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
                <a href="{{ route('register') }}" class="btn btn-outline-light">Registrarse</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    {{-- 🔸 HERO --}}
    <section class="hero">
        <h1>¿Quiénes Somos?</h1>
        <p>Comprometidos con la construcción, ingeniería y desarrollo sostenible en el Perú.</p>
    </section>

    {{-- 🔸 SECCIÓN DE INFORMACIÓN --}}
    <section class="info-section text-center">
        <div class="container">
            <h2 class="mb-4">Construyendo el futuro con pasión y excelencia</h2>
            <p>
                En <strong>Grupo Lozcam</strong> nos especializamos en la ejecución de proyectos de 
                <strong>construcción, diseño arquitectónico, asesoría técnica</strong> y elaboración de planos 
                estructurales y eléctricos con personal altamente calificado. 
                Utilizamos herramientas como <strong>AutoCAD</strong> y tecnologías modernas para garantizar 
                precisión y eficiencia en cada obra.
            </p>

            <div class="my-5">
                <img src="{{ asset('imagenes/equipo_lozcam.jpg') }}" alt="Equipo Lozcam" 
                     class="img-fluid rounded shadow" style="max-width: 900px;">
            </div>

            <div class="card map-card shadow-sm mx-auto" style="max-width: 700px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-2 text-dark">📍 Ubícanos en:</h5>
                    <p class="text-secondary">Av. Giráldez 580, Huancayo - Perú</p>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3900.8870323227363!2d-75.21041528467969!3d-12.06670824558032!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x910e97e0e8a4b9a3%3A0x8b2457e3d3eaf76a!2sHuancayo!5e0!3m2!1ses!2spe!4v1700487445428!5m2!1ses!2spe"
                        width="100%" height="250" style="border:0;" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            </div>

            <div class="mt-5">
                <a href="{{ route('public.index') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left-circle"></i> Volver al inicio
                </a>
                <a href="{{ route('public.calificaciones') }}" class="btn btn-warning text-dark fw-bold">
                    <i class="bi bi-star-fill"></i> Ver calificaciones
                </a>
            </div>
        </div>
    </section>

    {{-- 🔸 SECCIÓN DE CONTACTO --}}
    <section class="contact-section">
        <div class="container">
            <div class="row align-items-center text-center text-md-start">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3>Contáctanos</h3>
                    <div class="contact-info">
                        <p><i class="bi bi-geo-alt-fill"></i> Av. Giráldez 580 - Huancayo, Junín</p>
                        <p><i class="bi bi-telephone-fill"></i> (064) 457-918 | 956-478-221</p>
                        <p><i class="bi bi-envelope-fill"></i> contacto@grupolozcam.com</p>
                    </div>
                    <a href="mailto:contacto@grupolozcam.com" class="btn btn-contact mt-3">
                        <i class="bi bi-send-fill"></i> Contacta con nosotros
                    </a>
                </div>
                <div class="col-md-6">
                    <img src="{{ asset('imagenes/contacto_lozcam.jpg') }}" alt="Contacto Lozcam"
                         class="img-fluid rounded shadow" style="max-width: 90%;">
                </div>
            </div>
        </div>
    </section>

    {{-- 🔹 FOOTER --}}
    <footer>
        © 2025 Grupo Lozcam S.A.C. | Sistema de Gestión de Obras 
    </footer>

</body>
</html>
