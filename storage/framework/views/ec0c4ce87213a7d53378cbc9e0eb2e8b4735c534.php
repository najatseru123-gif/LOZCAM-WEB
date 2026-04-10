<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Administrador - Lozcam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('dashboard')); ?>">
                <span class="text-xl font-bold uppercase tracking-wide">LOZCAM</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAdmin">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                            <i class="bi bi-diagram-3"></i> Proyectos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.balance') ? 'active' : ''); ?>" href="<?php echo e(route('admin.balance')); ?>">
                            <i class="bi bi-graph-up"></i> Balance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.nomina') ? 'active' : ''); ?>" href="<?php echo e(route('admin.nomina')); ?>">
                            <i class="bi bi-people"></i> Nómina
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('admin.clientes') ? 'active' : ''); ?>" href="<?php echo e(route('admin.clientes')); ?>">
                            <i class="bi bi-person-lines-fill"></i> Clientes
                        </a>
                    </li>
                </ul>

                <span class="navbar-text text-light me-3">
                    <i class="bi bi-person-circle"></i> <?php echo e(Auth::user()->name ?? 'Administrador'); ?>

                </span>

                <a href="<?php echo e(route('logout')); ?>" class="btn btn-outline-danger btn-sm"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Cerrar sesión
                </a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
            </div>
        </div>
    </nav>

    
    <main class="container py-4">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\vboxuser\Downloads\___ENTREGA LOZCAM BETA 1\___ENTREGA LOZCAM BETA 1\lozcam-main\resources\views/layouts/admin.blade.php ENDPATH**/ ?>