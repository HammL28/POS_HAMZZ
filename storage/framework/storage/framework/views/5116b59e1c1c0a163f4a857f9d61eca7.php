<?php $__env->startSection('title', 'Dashboard - POS System'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<style>
    /* ==========================================
       CSS VARIABLES (CLEAN WHITE THEME)
       ========================================== */
    :root {
        /* Warna Banner & Accent */
        --primary-gradient: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #ec4899 100%);
        --accent-gradient: linear-gradient(135deg, #ec4899 0%, #f472b6 100%);

        /* DIBUAT UTAMA MENJADI PUTIH BERSIH */
        --bg-slate: #ffffff; 
        --card-bg: #ffffff;
        --card-border: #e2e8f0;
        --text-primary: #0f172a;
        --text-secondary: #64748b;

        --purple-soft: #f3e8ff; /* Ungu muda halus untuk highlight */
        --purple-text: #7c3aed; /* Ungu tegas */
        --table-head-bg: #f8fafc;
        --table-hover-bg: #f1f5f9;

        --radius-lg: 20px;
        --radius-md: 14px;
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* DARK MODE DISABLED / ADJUSTED TO WHITE */
    @media (prefers-color-scheme: dark) {
        :root {
            --bg-slate: #ffffff;
            --card-bg: #ffffff;
            --card-border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --purple-soft: #f3e8ff;
            --purple-text: #7c3aed;
            --table-head-bg: #f8fafc;
            --table-hover-bg: #f1f5f9;
        }
    }

    body.dark {
        --bg-slate: #ffffff;
        --card-bg: #ffffff;
        --card-border: #e2e8f0;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --purple-soft: #f3e8ff;
        --purple-text: #7c3aed;
        --table-head-bg: #f8fafc;
        --table-hover-bg: #f1f5f9;
    }

    body {
        background-color: #ffffff !important;
        color: var(--text-primary);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* HEADER BANNER (PURPLE GRADIENT) */
    .dashboard-header-banner {
        background: var(--primary-gradient) !important;
        border-radius: var(--radius-lg);
        padding: 2.5rem 2.25rem;
        color: #ffffff !important;
        box-shadow: 0 10px 25px -5px rgba(124, 58, 237, 0.25);
        position: relative;
        overflow: hidden;
    }

    .dashboard-header-banner::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -8%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .date-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        padding: 0.4rem 1rem;
        font-size: 0.825rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* QUICK ACTIONS BUTTONS */
    .btn-quick-action {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff !important;
        border-radius: 12px;
        padding: 0.65rem 1.25rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-quick-action:hover {
        background: #ffffff;
        color: #7c3aed !important;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    /* CARDS & HOVER EFFECTS */
    .dashboard-card {
        border-radius: var(--radius-md);
        border: 1px solid var(--card-border) !important;
        background: var(--card-bg) !important;
        transition: var(--transition);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(124, 58, 237, 0.12);
        border-color: rgba(124, 58, 237, 0.3) !important;
    }

    .card-top-accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .icon-box-modern {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
        transition: var(--transition);
    }

    .dashboard-card:hover .icon-box-modern {
        transform: scale(1.08);
    }

    .bg-purple-subtle-custom {
        background-color: var(--purple-soft) !important;
        color: var(--purple-text) !important;
    }

    .section-title {
        color: var(--text-primary) !important;
        font-weight: 800;
        letter-spacing: -0.3px;
    }

    .text-dark {
        color: var(--text-primary) !important;
    }

    .text-muted {
        color: var(--text-secondary) !important;
    }

    /* TABLES STYLE */
    .table-custom {
        margin-bottom: 0;
        color: var(--text-primary) !important;
    }

    .table-custom thead {
        background-color: var(--table-head-bg) !important;
        border-bottom: 1px solid var(--card-border) !important;
    }

    .table-custom th {
        color: var(--text-secondary) !important;
        font-size: 0.725rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        font-weight: 700;
        padding: 0.875rem 1.25rem;
        border: none;
    }

    .table-custom td {
        padding: 1rem 1.25rem;
        color: var(--text-primary) !important;
        border-bottom: 1px solid var(--card-border) !important;
        font-size: 0.9rem;
    }

    .table-custom tbody tr {
        transition: var(--transition);
    }

    .table-custom tbody tr:hover {
        background-color: var(--table-hover-bg) !important;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none !important;
    }

    /* ACTION TILE STYLE */
    .action-tile {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        padding: 0.875rem 1rem;
        border-radius: 12px;
        border: 1px solid var(--card-border);
        background-color: var(--card-bg);
        text-decoration: none;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.875rem;
        transition: var(--transition);
    }

    .action-tile:hover {
        background-color: var(--card-bg);
        border-color: var(--purple-text);
        color: var(--purple-text);
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.12);
        transform: translateX(4px);
    }
</style>

<div class="container py-4">

    
    <div class="dashboard-header-banner mb-4">
        <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <div class="date-badge">
                        <i class="bi bi-calendar3"></i>
                        <span>Hari ini &bull; <?php echo e($tanggalHariIni->translatedFormat('l, d F Y')); ?></span>
                    </div>
                    
                    <div class="date-badge">
                        <i class="bi bi-clock-history"></i>
                        <span id="liveClock">00:00:00 WIB</span>
                    </div>
                </div>
                <h1 class="fw-bold text-white mb-2 fs-2">
                    Selamat Datang Kembali! 👋
                </h1>
                <p class="text-white-50 mb-0">Berikut adalah ringkasan aktivitas transaksi, inventaris, dan performa toko Anda.</p>
            </div>

            
            <div class="col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="<?php echo e(route('penjualan.index')); ?>" class="btn-quick-action">
                    <i class="bi bi-cart-plus fs-5"></i> Kasir / Transaksi
                </a>
                <a href="<?php echo e(route('produk.index')); ?>" class="btn-quick-action">
                    <i class="bi bi-box-seam fs-5"></i> Kelola Produk
                </a>
            </div>
        </div>
    </div>


    
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\User::class)): ?>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center">
            <div class="icon-box-modern bg-purple-subtle-custom me-3 shadow-sm">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
                <h4 class="section-title mb-0 fs-5">Penjualan Hari Ini</h4>
                <span class="text-muted small">Rincian performa keuangan harian</span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">

        
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-purple-subtle-custom" style="background-color: var(--purple-text) !important;"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Total Pendapatan</span>
                        <div class="icon-box-modern bg-purple-subtle-custom">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2 text-dark fs-3">
                        Rp <?php echo e(number_format($ringkasan['total_penjualan'], 0, ',', '.')); ?>

                    </h3>
                    <span class="badge bg-success-subtle text-success rounded-pill fw-semibold" style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-up-short"></i> Omset Hari Ini
                    </span>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-info"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Jumlah Transaksi</span>
                        <div class="icon-box-modern bg-info-subtle text-info">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2 text-dark fs-3">
                        <?php echo e(number_format($ringkasan['total_transaksi'], 0, ',', '.')); ?> <span class="fs-6 text-muted fw-normal">Transaksi</span>
                    </h3>
                    <span class="text-muted small">Total pesanan selesai</span>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-success"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Tunai (Cash)</span>
                        <div class="icon-box-modern bg-success-subtle text-success">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-success mb-2 fs-3">
                        Rp <?php echo e(number_format($ringkasan['total_cash'], 0, ',', '.')); ?>

                    </h3>
                    <span class="text-muted small">Uang di laci kasir</span>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-card h-100 p-3">
                <div class="card-top-accent bg-primary"></div>
                <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Non Tunai (QRIS/TF)</span>
                        <div class="icon-box-modern bg-primary-subtle text-primary">
                            <i class="bi bi-credit-card"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-primary mb-2 fs-3">
                        Rp <?php echo e(number_format($ringkasan['total_non_tunai'], 0, ',', '.')); ?>

                    </h3>
                    <span class="text-muted small">Transfer / QRIS</span>
                </div>
            </div>
        </div>

    </div>

    <?php endif; ?>


    
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box-modern bg-purple-subtle-custom" style="width: 42px; height: 42px; font-size: 1.1rem;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark fs-5">Produk Terlaris (Best Seller)</h5>
                            <span class="text-muted small">Item dengan performa penjualan tertinggi</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0 mt-2">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Nama Produk</th>
                                    <th>Sisa Stok Saat Ini</th>
                                    <th class="pe-4 text-end">Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="fw-semibold text-dark ps-4">
                                        <i class="bi bi-box-seam me-2 text-muted"></i><?php echo e($produk->nama); ?>

                                    </td>
                                    <td>
                                        <span class="badge bg-body-tertiary text-dark border px-3 py-1.5 fw-normal rounded-pill">
                                            <?php echo e($produk->stok); ?> Unit Sisa
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <span class="badge bg-purple-subtle-custom px-3 py-2 rounded-pill fw-bold">
                                            <i class="bi bi-bag-check-fill me-1"></i> <?php echo e(number_format($produk->total_terjual, 0, ',', '.')); ?> Terjual
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        <span>Belum ada data penjualan produk terlaris</span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center">
            <div class="icon-box-modern bg-warning-subtle text-warning me-3 shadow-sm">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <h4 class="section-title mb-0 fs-5">Status Inventaris</h4>
                <span class="text-muted small">Pantau ketersediaan produk di gudang</span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                    <span class="fw-bold text-warning d-flex align-items-center gap-2 fs-6">
                        <i class="bi bi-exclamation-triangle-fill"></i> Stok Menipis
                    </span>
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">
                        <?php echo e(method_exists($produkStokRendah, 'count') ? $produkStokRendah->count() : count($produkStokRendah)); ?> Produk
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width: 60px;">#</th>
                                    <th>Produk</th>
                                    <th class="pe-4 text-end">Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $produkStokRendah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-4 text-muted small fw-semibold">
                                        <?php echo e(method_exists($produkStokRendah, 'firstItem') ? $produkStokRendah->firstItem() + $index : $loop->iteration); ?>

                                    </td>
                                    <td class="fw-semibold text-dark"><?php echo e($produk->nama); ?></td>
                                    <td class="pe-4 text-end">
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-bold">
                                            <?php echo e($produk->stok); ?> Unit
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                                        <span>Stok barang masih dalam batas aman</span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                    <span class="fw-bold text-danger d-flex align-items-center gap-2 fs-6">
                        <i class="bi bi-x-circle-fill"></i> Stok Habis
                    </span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                        <?php echo e(method_exists($produkStokHabis, 'count') ? $produkStokHabis->count() : count($produkStokHabis)); ?> Produk
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4" style="width: 60px;">#</th>
                                    <th>Produk</th>
                                    <th class="pe-4 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $produkStokHabis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-4 text-muted small fw-semibold">
                                        <?php echo e(method_exists($produkStokHabis, 'firstItem') ? $produkStokHabis->firstItem() + $index : $loop->iteration); ?>

                                    </td>
                                    <td class="fw-semibold text-dark"><?php echo e($produk->nama); ?></td>
                                    <td class="pe-4 text-end">
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                            Habis (0)
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="bi bi-emoji-smile-fill text-primary fs-1 d-block mb-2"></i>
                                        <span>Tidak ada stok produk yang habis</span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>


<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('liveClock').textContent = `${hours}:${minutes}:${seconds} WIB`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_ilham\resources\views/dashboard.blade.php ENDPATH**/ ?>