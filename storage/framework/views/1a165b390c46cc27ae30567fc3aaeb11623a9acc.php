<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupo Lozcam S.A.C.</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('<?php echo e(asset('imagenes/fondo_maquinaria.jpg')); ?>') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            position: relative;
        }

        /* Capa oscura sobre la imagen */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            z-index: 0;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.8) !important;
            border-bottom: 3px solid #F7931E;
        }

        .navbar-brand strong {
            color: #F7931E;
            font-weight: 700;
        }

        .btn-outline-light {
            border-color: #F7931E;
            color: #F7931E;
        }

        .btn-outline-light:hover {
            background-color: #F7931E;
            color: #000;
        }

        h1 {
            font-weight: 700;
            color: #F7931E;
        }

        p {
            color: #ddd;
        }

        .section-title {
            color: #F7931E;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        footer {
            background: rgba(0, 0, 0, 0.9);
            color: #fff;
            border-top: 2px solid #F7931E;
            padding: 20px 0;
            margin-top: 50px;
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

    
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="<?php echo e(asset('imagenes/lozcam.jpg')); ?>" alt="Logo Lozcam" width="45" class="me-2">
                <strong>Grupo Lozcam</strong>
            </a>

            <div class="ms-auto">
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light">Iniciar sesión</a>
            </div>
        </div>
    </nav>

    
    <div class="content text-center py-5">
        <div class="container">
            <h1 class="mb-3">Bienvenido a Grupo Lozcam S.A.C.</h1>
            <p class="lead mb-5">Soluciones profesionales en construcción, ingeniería y gestión de obras a nivel nacional.</p>

            <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                <a href="<?php echo e(route('public.proyectos')); ?>" class="btn btn-outline-light px-4 py-2">Proyectos realizados</a>
                <a href="<?php echo e(route('public.contacto')); ?>" class="btn btn-outline-light px-4 py-2">¿Quiénes somos?</a>
            </div>

            
            <div class="my-4">
                <img src="<?php echo e(asset('imagenes/lozcam.jpg')); ?>" alt="Banner Lozcam" 
                     class="img-fluid rounded shadow-lg" style="max-width: 850px;">
            </div>
        </div>
    </div>
    
<section class="py-5 text-center" style="background: rgba(0,0,0,0.85); border-top: 2px solid #F7931E; border-bottom: 2px solid #F7931E;">
    <div class="container">
        <h2 class="text-warning fw-bold mb-3">¡Crea tu nuevo proyecto con nosotros!</h2>
        <p class="text-light mb-4">
            Regístrate en nuestro sistema y gestiona tus obras de manera profesional.<br>
            Visualiza tus avances, sube planos, solicita aprobaciones y descarga comprobantes.
        </p>
        
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?php echo e(route('register')); ?>" class="btn btn-warning text-dark fw-bold px-4 py-2">
                <i class="bi bi-person-plus-fill"></i> Crear cuenta
            </a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-warning fw-bold px-4 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
            </a>
            <a href="<?php echo e(route('public.proyectos')); ?>" class="btn btn-outline-light fw-bold px-4 py-2">
                <i class="bi bi-briefcase-fill"></i> Ver proyectos
            </a>
        </div>
    </div>
</section>


    
    <footer>
        <div class="container text-start">
            <div class="row text-white">
                <div class="col-md-4 mb-3">
                    <h5 class="section-title"><i class="bi bi-geo-alt-fill"></i> DIRECCIÓN</h5>
                    <p>Av. Giráldez 580 - Huancayo, Junín</p>
                    <p>Av. Las Flores 124 - El Tambo</p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="section-title"><i class="bi bi-telephone-fill"></i> TELÉFONOS</h5>
                    <p>📞 (064) 457-918</p>
                    <p>📱 956 478 221 - 987 553 012</p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5 class="section-title"><i class="bi bi-envelope-fill"></i> E-MAIL</h5>
                    <p><a href="mailto:grupolozcam@gmail.com">grupolozcam@gmail.com</a></p>
                    <p><a href="mailto:contacto@grupolozcam.com">contacto@grupolozcam.com</a></p>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.3);">

            <div class="text-center small">
                © 2025 Grupo Lozcam S.A.C. | Todos los derechos reservados<br>
                 <strong>
            </div>
        </div>
    </footer>

</body>
</html>

<?php /**PATH C:\Users\vboxuser\Downloads\___ENTREGA LOZCAM BETA 1\___ENTREGA LOZCAM BETA 1\lozcam-main\resources\views/public/index.blade.php ENDPATH**/ ?>