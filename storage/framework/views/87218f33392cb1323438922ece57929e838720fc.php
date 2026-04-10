<?php
    $user = auth()->user();
    if (!$user || $user->rol_id != 1) {
        header('Location: ' . route('cliente.dashboard'));
        exit();
    }
?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    
    <div class="text-center mb-4">
        <img src="<?php echo e(asset('imagenes/lozcam.jpg')); ?>" width="120" alt="Logo Lozcam">
        <h2 class="mt-3">Panel de Administración</h2>
        <p class="text-muted">
            Bienvenido, <strong><?php echo e($user->nombre); ?></strong>
        </p>
        <span class="badge bg-primary"><?php echo e($user->rol->nombre ?? 'Usuario'); ?></span>
    </div>

    
    <div class="row mb-4">
        
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill"></i> Total Usuarios</h5>
                    <p class="card-text display-4"><?php echo e($stats['totalUsuarios']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-diagram-3"></i> Proyectos Activos</h5>
                    <p class="card-text display-4"><?php echo e($stats['proyectosActivos']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-graph-up"></i> Promedio Progreso</h5>
                    <p class="card-text display-4"><?php echo e(number_format($stats['promedioProgreso'], 1)); ?>%</p>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-file-earmark-text-fill"></i> Total Reportes</h5>
                    <p class="card-text display-4"><?php echo e($stats['totalReportes']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-clock-fill"></i> Pendientes</h5>
                    <p class="card-text display-4"><?php echo e($stats['reportesPendientes']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-gear-fill"></i> En Desarrollo</h5>
                    <p class="card-text display-4"><?php echo e($stats['reportesEnDesarrollo']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-currency-dollar"></i> Total Pagos</h5>
                    <p class="card-text display-4"><?php echo e($stats['totalPagos']); ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-check-circle-fill"></i> Pagos Aprobados</h5>
                    <p class="card-text display-4"><?php echo e($stats['pagosAprobados']); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-list-task"></i> Proyectos Recientes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Proyecto</th>
                            <th>Cliente</th>
                            <th>Progreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $proyectos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proyecto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($proyecto->nombre); ?></strong>
                                    <br><small class="text-muted"><?php echo e($proyecto->descripcion ? Str::limit($proyecto->descripcion, 50) : ''); ?></small>
                                </td>
                                <td><?php echo e($proyecto->cliente->nombre ?? 'N/A'); ?></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo e($proyecto->progreso); ?>%">
                                            <?php echo e(number_format($proyecto->progreso, 1)); ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.proyectos.show', $proyecto)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Ver
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox"></i> No hay proyectos aún
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Accesos Rápidos</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.solicitudes')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-file-earmark-check"></i> Solicitudes
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.clientes')); ?>" class="btn btn-outline-success w-100">
                        <i class="bi bi-people"></i> Clientes
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.pagos')); ?>" class="btn btn-outline-warning w-100">
                        <i class="bi bi-credit-card"></i> Pagos
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.reportes')); ?>" class="btn btn-outline-info w-100">
                        <i class="bi bi-bar-chart"></i> Reportes
                    </a>
                </div>
            </div>
            <div class="row text-center mt-2">
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.balance')); ?>" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-wallet2"></i> Balance
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('admin.nomina')); ?>" class="btn btn-outline-dark w-100">
                        <i class="bi bi-person-badge"></i> Nómina
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('usuarios.index')); ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-person-lines"></i> Gestión Usuarios
                    </a>
                </div>
                <div class="col-md-3 mb-2">
                    <a href="<?php echo e(route('obras.index')); ?>" class="btn btn-outline-success w-100">
                        <i class="bi bi-building"></i> Obras
                    </a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Información de Cuenta</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <tr>
                    <th>Nombre:</th>
                    <td><?php echo e($user->nombre); ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo e($user->email); ?></td>
                </tr>
                <tr>
                    <th>Rol:</th>
                    <td><?php echo e($user->rol->nombre ?? 'Sin rol asignado'); ?></td>
                </tr>
                <tr>
                    <th>Estado:</th>
                    <td>
                        <span class="badge bg-<?php echo e($user->estado === 'aprobado' ? 'success' : 'warning'); ?>">
                            <?php echo e($user->estado ?? 'Pendiente'); ?>

                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\vboxuser\Downloads\___ENTREGA LOZCAM BETA 1\___ENTREGA LOZCAM BETA 1\lozcam-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>