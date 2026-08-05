<?php $__env->startSection('title', 'Login - POS System'); ?>

<?php $__env->startSection('content'); ?>

<style>
    body {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #e879f9 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .login-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        background: #ffffff;
        overflow: hidden;
        width: 100%;
        max-width: 420px;
    }

    .login-header {
        background: transparent;
        padding: 2.5rem 2rem 1rem 2rem;
        border-bottom: none;
    }

    .login-icon-wrapper {
        width: 65px;
        height: 65px;
        background: #f3e8ff;
        color: #7c3aed;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem auto;
    }

    .form-control {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        border: 1.5px solid #e2e8f0;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.15);
    }

    .btn-gradient-login {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        border: none;
        color: white;
        padding: 0.8rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.25s ease;
    }

    .btn-gradient-login:hover {
        background: linear-gradient(135deg, #6d28d9 0%, #9333ea 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(124, 58, 237, 0.35);
        color: white;
    }

    .error-badge {
        font-size: 0.8rem;
        border-radius: 8px;
        padding: 0.35rem 0.6rem;
        margin-top: 0.4rem;
        display: inline-block;
    }
</style>

<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card login-card">
        
        
        <div class="login-header text-center">
            <div class="login-icon-wrapper shadow-sm">
                <i class="bi bi-shop fs-2"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Masuk POS</h4>
            <p class="text-muted small">Silakan login untuk mengelola transaksi</p>
        </div>

        
        <div class="card-body px-4 pb-4">
            <form action="<?php echo e(route('auth')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email</label>
                    <div class="input-group">
                        <input type="email" 
                               name="email" 
                               value="<?php echo e(old('email')); ?>"
                               class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="email" 
                               placeholder="nama@email.com" 
                               required 
                               autofocus>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold text-secondary small">Kata Sandi</label>
                    <input type="password" 
                           name="password" 
                           class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           id="password" 
                           placeholder="••••••••" 
                           required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="d-grid">
                    <button type="submit" class="btn btn-gradient-login d-flex align-items-center justify-content-center gap-2">
                        <span>Masuk</span>
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<?php if(session('success')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "<?php echo e(session('success')); ?>",
            timer: 2500,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-4'
            }
        });
    </script>
<?php endif; ?>


<?php if(session('error')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Masuk',
            text: "<?php echo e(session('error')); ?>",
            confirmButtonColor: '#7c3aed',
            customClass: {
                popup: 'rounded-4'
            }
        });
    </script>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_ilham\resources\views/login.blade.php ENDPATH**/ ?>