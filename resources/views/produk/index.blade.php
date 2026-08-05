@extends('layouts.app')

@section('title', 'Kelola Produk - POS ILHAM')

@section('content')

{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Color Palette & Variables - Purple Gradient Theme */
    :root {
        --purple-deep: #6366f1;
        --purple-main: #8b5cf6;
        --purple-light: #a855f7;
        --purple-bright: #c084fc;
        --pink-accent: #e879f9;
        --bg-slate: #f5f3ff;
    }

    body {
        background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 50%, #f3e8ff 100%) !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Gradient Header Banner */
    .banner-purple-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%) !important;
        color: #ffffff !important;
    }

    /* Custom Card & Table Styling */
    .custom-card {
        border: 1px solid rgba(139, 92, 246, 0.2) !important;
        box-shadow: 0 4px 16px rgba(139, 92, 246, 0.1);
    }

    .stat-card {
        border-radius: 16px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.02) 0%, rgba(168, 85, 247, 0.05) 100%);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(139, 92, 246, 0.2);
        border-color: rgba(139, 92, 246, 0.4);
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

    .product-name-text {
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

    .custom-table tbody tr:hover .product-name-text {
        color: #7c3aed !important;
    }

    /* Search Box & Inputs */
    .bg-search {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        transition: all 0.2s ease;
    }

    .search-box:focus-within .bg-search {
        background-color: #ffffff !important;
        border-color: var(--purple-main) !important;
    }

    /* Badges & Soft Color Elements */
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

    .badge-soft-danger {
        background-color: #fee2e2 !important;
        color: #b91c1c !important;
        border: 1px solid #fca5a5 !important;
    }

    .badge-soft-info {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        border: 1px solid #bae6fd !important;
    }

    /* Action Buttons */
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

    /* Thumbnail styling */
    .product-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 10px;
    }

    .product-thumb-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background-color: #f3e8ff;
        color: #7c3aed;
    }

    /* SweetAlert2 Custom Styling */
    .swal2-popup {
        border-radius: 20px !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }
    .swal2-styled.swal2-confirm {
        border-radius: 50px !important;
        padding: 8px 24px !important;
    }
    .swal2-styled.swal2-cancel {
        border-radius: 50px !important;
        padding: 8px 24px !important;
    }
</style>

<div class="container py-4" style="padding-top: 5rem;">

    {{-- HEADER BANNER GRADIENT --}}
    <div class="banner-purple-gradient p-4 p-md-5 rounded-4 mb-4 position-relative overflow-hidden shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <h2 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill fs-2"></i> Kelola Produk
                </h2>
                <p class="text-white opacity-75 small mb-0">Kelola inventaris, jenis produk, harga jual, dan stok barang toko Anda secara terpusat.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="window.print()" class="btn btn-outline-light rounded-pill px-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Data</span>
                </button>

                @can('create', App\Models\Produk::class)
                    <a href="{{ route('produk.create') }}" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="color: #7c3aed !important;">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Tambah Produk</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="position-absolute end-0 bottom-0 opacity-25 pe-4 pb-2 d-none d-md-block">
            <i class="bi bi-bag-check-fill text-white" style="font-size: 5rem;"></i>
        </div>
    </div>

    {{-- STATISTIK RINGKASAN PRODUK --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #f3e8ff; color: #7c3aed; width: 48px; height: 48px;">
                        <i class="bi bi-boxes fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Produk</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ method_exists($products, 'total') ? $products->total() : count($products) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #dcfce7; color: #16a34a; width: 48px; height: 48px;">
                        <i class="bi bi-stack fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total Item Stok</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $products->sum('stok') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #fef3c7; color: #d97706; width: 48px; height: 48px;">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Stok Kritis</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $products->where('stok', '<=', 10)->where('stok', '>', 0)->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #fee2e2; color: #dc2626; width: 48px; height: 48px;">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Stok Habis</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $products->where('stok', 0)->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CARD --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 custom-card">
        
        {{-- CARD HEADER / FILTER & SEARCH --}}
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <form action="{{ route('produk.index') }}" method="GET">
                <div class="row g-2 justify-content-between align-items-center">
                    
                    {{-- SEARCH BAR --}}
                    <div class="col-md-4 col-lg-4">
                        <div class="input-group search-box">
                            <span class="input-group-text border-end-0 text-muted rounded-start-pill ps-3 bg-search">
                                <i class="bi bi-search" style="color: #7c3aed;"></i>
                            </span>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control border-start-0 rounded-end-pill ps-0 bg-search shadow-none"
                                placeholder="Cari nama atau jenis..."
                                id="fastSearchInput"
                            >
                        </div>
                    </div>

                    {{-- FILTER KATEGORI & STATUS STOK --}}
                    <div class="col-md-8 col-lg-7 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
                        
                        {{-- FILTER JENIS / KATEGORI --}}
                        <select name="jenis" class="form-select bg-search rounded-pill shadow-none border-0 w-auto" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            <option value="Minuman" {{ request('jenis') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="Makanan" {{ request('jenis') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Cemilan / Snack" {{ request('jenis') == 'Cemilan / Snack' ? 'selected' : '' }}>Cemilan / Snack</option>
                            <option value="Lainnya" {{ request('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>

                        {{-- FILTER STATUS STOK --}}
                        <select name="stok_status" class="form-select bg-search rounded-pill shadow-none border-0 w-auto" onchange="this.form.submit()">
                            <option value="">Semua Status Stok</option>
                            <option value="ready" {{ request('stok_status') == 'ready' ? 'selected' : '' }}>Stok Tersedia (>10)</option>
                            <option value="kritis" {{ request('stok_status') == 'kritis' ? 'selected' : '' }}>Stok Kritis (1-10)</option>
                            <option value="habis" {{ request('stok_status') == 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                        </select>

                        @if(request('search') || request('jenis') || request('stok_status'))
                            <a href="{{ route('produk.index') }}" class="btn btn-sm btn-light rounded-pill px-3 text-muted border-0">
                                <i class="bi bi-x-circle me-1"></i>Reset
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>

        {{-- TABLE SECTION --}}
        <div class="card-body p-0 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 custom-table">
                    <thead class="bg-table-head border-0">
                        <tr class="table-head-text small">
                            <th class="ps-4" style="width: 5%;">NO</th>
                            <th style="width: 8%;">FOTO</th>
                            <th>NAMA PRODUK</th>
                            <th>JENIS / KATEGORI</th>
                            <th>DITAMBAHKAN</th>
                            <th>HARGA BELI</th>
                            <th>HARGA JUAL</th>
                            <th>STOK</th>
                            <th class="pe-4 text-end" style="width: 12%;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $product)
                        <tr class="product-row">
                            <td class="ps-4 text-muted small fw-medium">
                                {{ method_exists($products, 'firstItem') ? $products->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td>
                                @if($product->foto)
                                    <img src="{{ asset('storage/'.$product->foto) }}" alt="{{ $product->nama }}" class="product-thumb shadow-sm border">
                                @else
                                    <div class="product-thumb-placeholder d-flex align-items-center justify-content-center fw-bold shadow-sm">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="product-name-text d-block">{{ $product->nama }}</span>
                            </td>
                            <td>
                                <span class="badge badge-soft-info px-2 py-1 rounded-pill fw-medium">
                                    <i class="bi bi-tag-fill me-1"></i>{{ $product->jenis ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="text-muted small">
                                <span class="badge badge-soft-purple px-2 py-1 rounded-pill fw-normal">
                                    <i class="bi bi-person me-1"></i>{{ $product->user->name ?? '-' }}
                                </span>
                            </td>
                            <td class="text-secondary small fw-medium">
                                Rp {{ number_format($product->harga_beli, 0, ',', '.') }}
                            </td>
                            <td class="fw-bold text-dark small">
                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($product->stok > 10)
                                    <span class="badge badge-soft-emerald px-3 py-1 rounded-pill fw-semibold">
                                        {{ $product->stok }} Pcs
                                    </span>
                                @elseif($product->stok > 0)
                                    <span class="badge badge-soft-amber px-3 py-1 rounded-pill fw-semibold">
                                        {{ $product->stok }} Pcs (Kritis)
                                    </span>
                                @else
                                    <span class="badge badge-soft-danger px-3 py-1 rounded-pill fw-semibold">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- DETAIL --}}
                                    @can('view', $product)
                                        <a href="{{ route('produk.show', $product) }}" class="btn btn-action-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Lihat Detail">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                    @endcan

                                    {{-- EDIT --}}
                                    @can('update', $product)
                                        <a href="{{ route('produk.edit', $product) }}" class="btn btn-action-edit rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Edit Produk">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                    @endcan

                                    {{-- DELETE (Panggil Pop-up SweetAlert) --}}
                                    @can('delete', $product)
                                        <button type="button" 
                                                class="btn btn-action-delete rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                style="width: 34px; height: 34px;" 
                                                title="Hapus Produk" 
                                                onclick="triggerDeleteModal('{{ route('produk.destroy', $product) }}', '{{ $product->nama }}')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam text-secondary fs-1 d-block mb-2"></i>
                                <span>Tidak ada data produk yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION FOOTER --}}
        @if(method_exists($products, 'hasPages') && $products->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-3 border-top">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span class="small text-muted">
                        Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} produk
                    </span>
                    <div>
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        @endif

    </div>

</div>

{{-- FORM HIDDEN UNTUK PROSES HAPUS (DITANGANI SWEETALERT) --}}
<form id="globalDeleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    // Trigger Pop-up Hapus Produk Presisi dengan SweetAlert2
    function triggerDeleteModal(deleteUrl, productName) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: `Apakah Anda yakin ingin menghapus produk "${productName}"? Data ini tidak dapat dikembalikan.`,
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
                const form = document.getElementById('globalDeleteForm');
                form.action = deleteUrl;
                form.submit();
            }
        });
    }

    // Instant Fast Search & Auto Show Alert Errors/Success
    document.addEventListener('DOMContentLoaded', function() {
        // Pop-up Notifikasi Gagal jika ada
        @if (session('error'))
            Swal.fire({
                title: 'Gagal Dihapus!',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#7c3aed',
                confirmButtonText: 'Mengerti'
            });
        @endif

        // Pop-up Notifikasi Berhasil jika ada
        @if (session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#7c3aed',
                confirmButtonText: 'Tutup',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Instant Fast Search
        const searchInput = document.getElementById('fastSearchInput');
        const tableRows = document.querySelectorAll('.custom-table tbody tr.product-row');

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const keyword = this.value.toLowerCase();

                tableRows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    if (text.includes(keyword)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
</script>

@endsection