<?php $__env->startSection('title', 'Edit Produk'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<style>
    .banner-purple-gradient {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #e879f9 100%) !important;
        color: #ffffff !important;
    }
</style>

<div class="container py-4">

    
    <div class="banner-purple-gradient p-4 rounded-4 mb-4 shadow-sm">
        <h2 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square fs-2"></i> Edit Data Produk
        </h2>
        <p class="text-white opacity-75 small mb-0">Perbarui informasi, harga, stok, atau foto produk yang dipilih.</p>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-body p-4 p-md-5">
            <form action="<?php echo e(route('produk.update', $produk)); ?>"
                  method="POST"
                  enctype="multipart/form-data">
                <?php echo method_field('PUT'); ?>
                <?php echo $__env->make('produk._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </form>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_ilham\resources\views/produk/edit.blade.php ENDPATH**/ ?>