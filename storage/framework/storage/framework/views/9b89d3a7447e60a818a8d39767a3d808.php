<?php $__env->startSection('title', 'Riwayat Penjualan - POS ILHAM'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Color Palette & Variables */
    :root {
        --purple-main: #8b5cf6;
        --purple-dark: #7c3aed;
        --pink-accent: #ec4899;
        --bg-slate: #f8fafc;
    }

    body {
        background-color: var(--bg-slate) !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Gradient Header Banner */
    .banner-purple-gradient {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #e879f9 100%) !important;
        color: #ffffff !important;
    }

    /* Custom Card & Table Styling */
    .custom-card {
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
    }

    .stat-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
    }

    .bg-table-head {
        background-color: #f8fafc !important;
    }

    .table-head-text {
        color: #6b7280 !important;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .sale-code-text {
        color: #1e1b4b !important;
        font-weight: 600;
        transition: color 0.15s ease;
    }

    /* Table Hover Interactions */
    .custom-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .custom-table tbody tr:hover {
        background-color: #faf5ff !important;
    }

    .custom-table tbody tr:hover .sale-code-text {
        color: #7c3aed !important;
    }

    /* Search Box Focus State */
    .bg-search {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        transition: all 0.2s ease;
    }

    .search-box:focus-within .bg-search {
        background-color: #ffffff !important;
        border-color: var(--purple-main) !important;
    }

    /* Badges Style */
    .badge-soft-purple {
        background-color: #f3e8ff !important;
        color: #6d28d9 !important;
        border: 1px solid #ddd6fe !important;
    }

    .badge-soft-emerald {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #a7f3d0 !important;
    }

    .badge-soft-amber {
        background-color: #fef3c7 !important;
        color: #b45309 !important;
        border: 1px solid #fde68a !important;
    }

    .badge-soft-rose {
        background-color: #ffe4e6 !important;
        color: #be123c !important;
        border: 1px solid #fecdd3 !important;
    }

    .badge-soft-sky {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        border: 1px solid #bae6fd !important;
    }

    .badge-product-item {
        background-color: #ffffff !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 0.78rem;
    }

    /* Action Buttons (Detail, Edit, Delete Soft) */
    .btn-action-info {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        border: none !important;
        transition: all 0.2s ease;
    }
    .btn-action-info:hover {
        background-color: #0284c7 !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    .btn-action-edit {
        background-color: #fef3c7 !important;
        color: #d97706 !important;
        border: none !important;
        transition: all 0.2s ease;
    }
    .btn-action-edit:hover {
        background-color: #d97706 !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    .btn-action-delete {
        background-color: #fee2e2 !important;
        color: #dc2626 !important;
        border: none !important;
        transition: all 0.2s ease;
    }
    .btn-action-delete:hover {
        background-color: #dc2626 !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    /* SweetAlert2 Custom Styling */
    .swal2-popup {
        border-radius: 20px !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }
</style>

<div class="container py-4">

    
    <div class="banner-purple-gradient p-4 p-md-5 rounded-4 mb-4 position-relative overflow-hidden shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <h2 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
                    <i class="bi bi-receipt-cutoff fs-2"></i> Riwayat Penjualan
                </h2>
                <p class="text-white opacity-75 small mb-0">Pantau transaksi penjualan, metode pembayaran, dan laporan kasir secara real-time.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="window.print()" class="btn btn-outline-light rounded-pill px-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Laporan</span>
                </button>

                <a href="<?php echo e(route('penjualan.create')); ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="color: #7c3aed !important;">
                    <i class="bi bi-cart-plus-fill"></i>
                    <span>Transaksi Baru</span>
                </a>
            </div>
        </div>
        <div class="position-absolute end-0 bottom-0 opacity-25 pe-4 pb-2 d-none d-md-block">
            <i class="bi bi-currency-dollar text-white" style="font-size: 5rem;"></i>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #f3e8ff; color: #7c3aed; width: 48px; height: 48px;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Transaksi</span>
                        <h5 class="fw-bold mb-0 text-dark"><?php echo e(method_exists($sales, 'total') ? $sales->total() : count($sales)); ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #dcfce7; color: #16a34a; width: 48px; height: 48px;">
                        <i class="bi bi-wallet2 fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Omset Terlihat</span>
                        <h5 class="fw-bold mb-0 text-dark">Rp <?php echo e(number_format($sales->sum('total_pembayaran'), 0, ',', '.')); ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #e0f2fe; color: #0284c7; width: 48px; height: 48px;">
                        <i class="bi bi-qr-code-scan fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Digital (QRIS/Trf)</span>
                        <h5 class="fw-bold mb-0 text-dark"><?php echo e($sales->whereIn('metode_pembayaran', ['qris', 'transfer', 'QRIS', 'TRANSFER'])->count()); ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #fef3c7; color: #d97706; width: 48px; height: 48px;">
                        <i class="bi bi-cash-stack fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Pembayaran Tunai</span>
                        <h5 class="fw-bold mb-0 text-dark"><?php echo e($sales->whereIn('metode_pembayaran', ['tunai', 'cash', 'TUNAI', 'CASH'])->count()); ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 custom-card">
        
        
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <form action="<?php echo e(route('penjualan.index')); ?>" method="GET">
                <div class="row g-2 justify-content-between align-items-center">
                    
                    
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group search-box">
                            <span class="input-group-text border-end-0 text-muted rounded-start-pill ps-3 bg-search">
                                <i class="bi bi-search" style="color: #7c3aed;"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                value="<?php echo e(request()->search); ?>"
                                class="form-control border-start-0 rounded-end-pill ps-0 bg-search shadow-none"
                                placeholder="Cari kode / kasir..."
                            >
                        </div>
                    </div>

                    
                    <div class="col-md-7 col-lg-6 d-flex align-items-center justify-content-md-end gap-2">
                        <select name="metode" class="form-select bg-search rounded-pill shadow-none border-0 w-auto" onchange="this.form.submit()">
                            <option value="">Semua Metode</option>
                            <option value="tunai" <?php echo e(request('metode') == 'tunai' ? 'selected' : ''); ?>>Tunai</option>
                            <option value="qris" <?php echo e(request('metode') == 'qris' ? 'selected' : ''); ?>>QRIS</option>
                            <option value="transfer" <?php echo e(request('metode') == 'transfer' ? 'selected' : ''); ?>>Transfer</option>
                        </select>

                        <?php if(request('search') || request('metode')): ?>
                            <a href="<?php echo e(route('penjualan.index')); ?>" class="btn btn-sm btn-light rounded-pill px-3 text-muted border-0">
                                <i class="bi bi-x-circle me-1"></i>Reset
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            </form>
        </div>

        
        <div class="card-body p-0 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="bg-table-head border-0">
                        <tr class="table-head-text small">
                            <th class="ps-4" style="width: 4%;">NO</th>
                            <th style="width: 16%;">TANGGAL & WAKTU</th>
                            <th style="width: 14%;">KASIR</th>
                            <th style="width: 28%;">PRODUK DIBELI</th>
                            <th style="width: 15%;">TOTAL PEMBAYARAN</th>
                            <th style="width: 9%;">METODE</th>
                            <th style="width: 8%;">STATUS</th>
                            <th class="pe-4 text-end" style="width: 6%;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="sale-row">
                            <td class="ps-4 text-muted small fw-medium">
                                <?php echo e(method_exists($sales, 'firstItem') ? $sales->firstItem() + $loop->index : $loop->iteration); ?>

                            </td>
                            
                            
                            <td>
                                <?php if($sale->created_at): ?>
                                    <?php
                                        $waktuLokal = $sale->created_at->setTimezone('Asia/Jakarta');
                                    ?>
                                    <div class="d-inline-flex flex-column">
                                        <span class="fw-bold text-dark small" style="letter-spacing: 0.2px;">
                                            <?php echo e($waktuLokal->translatedFormat('d/m/Y')); ?>

                                        </span>
                                        <span class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-clock me-1" style="color: #8b5cf6;"></i><?php echo e($waktuLokal->format('H:i')); ?> WIB
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="badge badge-soft-purple px-2.5 py-1 rounded-pill fw-medium">
                                    <i class="bi bi-person-fill me-1"></i><?php echo e($sale->user->name ?? 'Sistem/Kasir'); ?>

                                </span>
                            </td>

                            
                            <td>
                                <?php if($sale->itemPenjualan && $sale->itemPenjualan->count() > 0): ?>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php $__currentLoopData = $sale->itemPenjualan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge badge-product-item rounded-2 px-2 py-1 shadow-sm d-inline-flex align-items-center gap-1">
                                                <span class="fw-semibold"><?php echo e($item->produk->nama ?? 'Produk Dihapus'); ?></span>
                                                <span class="badge bg-purple-soft text-purple rounded-pill px-1.5 py-0" style="background-color: #f3e8ff; color: #7c3aed; font-size: 0.7rem;">
                                                    x<?php echo e($item->kuantitas); ?>

                                                </span>
                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small fs-7"><em>Tidak ada item</em></span>
                                <?php endif; ?>
                            </td>

                            <td class="fw-bold text-dark">
                                Rp <?php echo e(number_format($sale->total_pembayaran, 0, ',', '.')); ?>

                            </td>
                            <td>
                                <?php $metode = strtolower($sale->metode_pembayaran); ?>
                                <?php if(in_array($metode, ['qris', 'transfer'])): ?>
                                    <span class="badge badge-soft-sky px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="bi bi-qr-code-scan me-1"></i><?php echo e(strtoupper($sale->metode_pembayaran)); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-soft-purple px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="bi bi-cash-stack me-1"></i><?php echo e(ucfirst($sale->metode_pembayaran)); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $status = strtolower($sale->status ?? 'selesai'); ?>
                                <?php if(in_array($status, ['selesai', 'success', 'lunas', 'completed'])): ?>
                                    <span class="badge badge-soft-emerald px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1"></i><?php echo e(ucfirst($status)); ?>

                                    </span>
                                <?php elseif(in_array($status, ['pending', 'proses'])): ?>
                                    <span class="badge badge-soft-amber px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="bi bi-clock-history me-1"></i><?php echo e(ucfirst($status)); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-soft-rose px-2.5 py-1 rounded-pill fw-semibold">
                                        <i class="bi bi-x-circle-fill me-1"></i><?php echo e(ucfirst($status)); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    
                                    <a href="<?php echo e(route('penjualan.show', $sale)); ?>" class="btn btn-action-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Lihat Struk / Detail">
                                        <i class="bi bi-receipt"></i>
                                    </a>

                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $sale)): ?>
                                        <a href="<?php echo e(route('penjualan.edit', $sale)); ?>" class="btn btn-action-edit rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Edit Transaksi">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                    <?php endif; ?>

                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $sale)): ?>
                                        <button type="button" 
                                                class="btn btn-action-delete rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                style="width: 34px; height: 34px;" 
                                                title="Hapus Transaksi"
                                                onclick="triggerDeleteSale('<?php echo e(route('penjualan.destroy', $sale)); ?>')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-receipt text-secondary fs-1 d-block mb-2"></i>
                                <span>Tidak ada data penjualan yang ditemukan.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <?php if(method_exists($sales, 'hasPages') && $sales->hasPages()): ?>
            <div class="card-footer bg-white border-0 px-4 py-3 border-top">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span class="small text-muted">
                        Menampilkan <?php echo e($sales->firstItem()); ?> - <?php echo e($sales->lastItem()); ?> dari <?php echo e($sales->total()); ?> transaksi
                    </span>
                    <div>
                        <?php echo e($sales->links()); ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>


<form id="globalDeleteSaleForm" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>

<script>
    // Trigger Pop-up SweetAlert2 Hapus Transaksi Penjualan
    function triggerDeleteSale(deleteUrl) {
        Swal.fire({
            title: 'Hapus Transaksi Penjualan?',
            text: 'Apakah Anda yakin ingin menghapus data penjualan ini? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'shadow-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('globalDeleteSaleForm');
                form.action = deleteUrl;
                form.submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Pop-up Alert Jika Ada Error
        <?php if(session('errors') || session('error')): ?>
            Swal.fire({
                title: 'Gagal!',
                text: "<?php echo e(session('errors') ?? session('error')); ?>",
                icon: 'error',
                confirmButtonColor: '#7c3aed',
                confirmButtonText: 'Mengerti'
            });
        <?php endif; ?>

        // Pop-up Alert Jika Sukses
        <?php if(session('success')): ?>
            Swal.fire({
                title: 'Berhasil!',
                text: "<?php echo e(session('success')); ?>",
                icon: 'success',
                confirmButtonColor: '#7c3aed',
                confirmButtonText: 'Tutup',
                timer: 3000,
                timerProgressBar: true
            });
        <?php endif; ?>
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pos_ilham\resources\views/penjualan/index.blade.php ENDPATH**/ ?>