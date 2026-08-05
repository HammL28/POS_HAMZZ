<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    
<div class="container">
     <?php echo $__env->yieldContent('content'); ?>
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
            title: 'Gagal!',
            text: "<?php echo e(session('error')); ?>",
            confirmButtonColor: '#7c3aed',
            customClass: {
                popup: 'rounded-4'
            }
        });
    </script>
<?php endif; ?>

</body>
</html><?php /**PATH C:\laragon\www\pos_ilham\resources\views/layouts/app.blade.php ENDPATH**/ ?>