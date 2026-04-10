<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Lozcam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo e(url('/')); ?>">
                <span class="text-xl font-bold text-white uppercase tracking-wide">LOZCAM</span>
            </a>
            <div class="d-flex text-white">
                <?php if(auth()->guard()->check()): ?>
                    <span class="me-3">👤 <?php echo e(Auth::user()->nombre ?? Auth::user()->name); ?></span>
                    <a href="<?php echo e(route('logout')); ?>"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Cerrar sesión
</a>
<form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
</form> 
                <?php else: ?>
                    <span>Invitado</span>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="text-center py-3 bg-dark text-white mt-4">
        <small>© 2025 Lozcam - Sistema de Gestión</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php /**PATH C:\Users\vboxuser\Downloads\___ENTREGA LOZCAM BETA 1\___ENTREGA LOZCAM BETA 1\lozcam-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>