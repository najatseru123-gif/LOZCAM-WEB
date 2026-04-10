<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%; border-radius: 15px;">
        
        
        <div class="text-center mb-4">
            <img src="<?php echo e(asset('imagenes/lozcam.jpg')); ?>" alt="Logo Lozcam" 
                 class="img-fluid" style="max-width: 120px; border-radius: 10px;">
        </div>

        <h3 class="text-center mb-4 fw-bold">Iniciar sesión</h3>

        
        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <input id="email" type="email" 
                       class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       name="email" value="<?php echo e(old('email')); ?>" 
                       required autocomplete="email" autofocus 
                       placeholder="Correo electrónico">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <input id="password" type="password" 
                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                       name="password" required autocomplete="current-password" 
                       placeholder="Contraseña">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-dark fw-bold">Acceder</button>
            </div>

            <div class="text-center mb-3">
                <a href="<?php echo e(route('password.request')); ?>">¿Olvidaste tu contraseña?</a><br>
                <a href="<?php echo e(route('register')); ?>">¿No tienes cuenta? Regístrate aquí</a>
            </div>
        </form>

        
        <div class="d-grid gap-2">
            <a href="#" class="btn btn-primary">
                <img src="<?php echo e(asset('imagenes/facebook.png')); ?>" alt="" width="20" class="me-2">
                Continuar con Facebook
            </a>
            <a href="#" class="btn btn-danger">
                <img src="<?php echo e(asset('imagenes/google.png')); ?>" alt="" width="20" class="me-2">
                Continuar con Google
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\vboxuser\Downloads\___ENTREGA LOZCAM BETA 1\___ENTREGA LOZCAM BETA 1\lozcam-main\resources\views/auth/login.blade.php ENDPATH**/ ?>