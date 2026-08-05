@extends('layouts.app')

@section('title', 'Kelola Users - POS ILHAM')

@section('content')

<style>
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

    /* Banner Styling */
    .banner-purple-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%) !important;
        color: #ffffff !important;
    }

    /* Card & Stats Styling */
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
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
    }

    /* User Avatars */
    .avatar-purple {
        background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%) !important;
        color: #7c3aed !important;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .avatar-img-table {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    /* Badges */
    .badge-role-admin {
        background-color: #f3e8ff !important;
        color: #6d28d9 !important;
        border: 1px solid #ddd6fe !important;
    }

    .badge-role-kasir {
        background-color: #fce7f3 !important;
        color: #be185d !important;
        border: 1px solid #fbcfe8 !important;
    }

    .badge-soft-emerald {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #a7f3d0 !important;
    }

    /* Table Customization */
    .bg-table-head {
        background-color: #f8fafc !important;
    }

    .table-head-text {
        color: #6b7280 !important;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .user-name-text {
        color: #1e1b4b !important;
        font-weight: 600;
        transition: color 0.15s ease;
    }

    .custom-table tbody tr {
        transition: background-color 0.15s ease;
        animation: fadeInUp 0.35s ease-in-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .custom-table tbody tr:hover {
        background-color: #faf5ff !important;
    }

    .custom-table tbody tr:hover .user-name-text {
        color: #7c3aed !important;
    }

    /* Search Input */
    .bg-search {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        transition: all 0.2s ease;
    }

    .search-box:focus-within .bg-search {
        background-color: #ffffff !important;
        border-color: var(--purple-main) !important;
    }

    /* Action Buttons */
    .btn-edit-soft {
        background-color: #fef3c7 !important;
        color: #d97706 !important;
        border: none !important;
        transition: all 0.2s ease;
    }

    .btn-edit-soft:hover {
        background-color: #d97706 !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    .btn-delete-soft {
        background-color: #fee2e2 !important;
        color: #dc2626 !important;
        border: none !important;
        transition: all 0.2s ease;
    }

    .btn-delete-soft:hover {
        background-color: #dc2626 !important;
        color: #ffffff !important;
        transform: scale(1.08);
    }
</style>

<div class="container py-4" style="padding-top: 5rem;">

    {{-- HEADER BANNER GRADIENT --}}
    <div class="banner-purple-gradient p-4 p-md-5 rounded-4 mb-4 position-relative overflow-hidden shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
            <div>
                <h2 class="fw-bold mb-1 text-white d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill fs-2"></i> Kelola Users
                </h2>
                <p class="text-white opacity-75 small mb-0">Atur hak akses, kredensial, dan kelola daftar pengguna sistem POS Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button onclick="window.print()" class="btn btn-outline-light rounded-pill px-3 shadow-sm fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Data</span>
                </button>

                <a href="{{ route('admin.users.create') }}" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold d-inline-flex align-items-center gap-2" style="color: #7c3aed !important;">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Tambah User</span>
                </a>
            </div>
        </div>
        <div class="position-absolute end-0 bottom-0 opacity-25 pe-4 pb-2 d-none d-md-block">
            <i class="bi bi-shield-check text-white" style="font-size: 5rem;"></i>
        </div>
    </div>

    {{-- STATISTIK RINGKASAN USER --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #f3e8ff; color: #7c3aed; width: 48px; height: 48px;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Total User</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ method_exists($users, 'total') ? $users->total() : count($users) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #e0f2fe; color: #0284c7; width: 48px; height: 48px;">
                        <i class="bi bi-shield-lock fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Administrator</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $users->filter(fn($u) => strtolower(is_object($u->role) ? $u->role->name : $u->role ?? '') == 'admin')->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #fce7f3; color: #be185d; width: 48px; height: 48px;">
                        <i class="bi bi-person-badge fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Petugas Kasir</span>
                        <h5 class="fw-bold mb-0 text-dark">{{ $users->filter(fn($u) => strtolower(is_object($u->role) ? $u->role->name : $u->role ?? '') != 'admin')->count() }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: #dcfce7; color: #16a34a; width: 48px; height: 48px;">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Status Sistem</span>
                        <h5 class="fw-bold mb-0 text-success" style="font-size: 0.95rem;">Aktif Normal</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CARD --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 custom-card">

        {{-- CARD HEADER / FILTER & SEARCH --}}
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <form action="{{ route('admin.users') }}" method="GET">
                <div class="row g-2 justify-content-between align-items-center">

                    {{-- Input Search --}}
                    <div class="col-md-5 col-lg-4">
                        <div class="input-group search-box">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control rounded-start-pill ps-3 bg-search shadow-none border-end-0"
                                placeholder="Cari nama atau email...">
                            <button class="btn bg-search border-start-0 rounded-end-pill pe-3 text-muted" type="submit">
                                <i class="bi bi-search" style="color: #7c3aed;"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Filter Role & Reset --}}
                    <div class="col-md-7 col-lg-6 d-flex align-items-center justify-content-md-end gap-2">
                        <select name="role" class="form-select bg-search rounded-pill shadow-none border-0 w-auto" onchange="this.form.submit()">
                            <option value="">Semua Role</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        </select>

                        @if(request('search') || request('role'))
                        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-light rounded-pill px-3 text-muted border-0">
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
                            <th>NAMA PENGGUNA</th>
                            <th>EMAIL</th>
                            <th>HAK AKSES / ROLE</th>
                            <th>STATUS</th>
                            <th class="pe-4 text-end" style="width: 15%;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        @php
                        $roleName = is_object($user->role) ? ($user->role->name ?? 'User') : ($user->role ?? 'User');
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small fw-medium">
                                {{ method_exists($users, 'firstItem') ? $users->firstItem() + $loop->index : $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-purple rounded-circle d-flex align-items-center justify-content-center shadow-sm overflow-hidden" style="width: 40px; height: 40px;">
                                        @if(isset($user->photo) && $user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}"
                                            alt="{{ $user->name }}"
                                            class="avatar-img-table"
                                            onerror="this.onerror=null; this.parentNode.innerHTML='{{ strtoupper(substr($user->name, 0, 1)) }}';">
                                        @else
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <span class="user-name-text d-block">{{ $user->name }}</span>
                                        <span class="text-muted small">ID User: #{{ $user->id }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small fw-medium">
                                <div class="d-flex align-items-center gap-1">
                                    <i class="bi bi-envelope me-1 text-muted"></i>
                                    <span>{{ $user->email }}</span>
                                    <button type="button"
                                        class="btn btn-sm btn-link text-muted p-0 ms-1 border-0"
                                        onclick="copyToClipboard('{{ $user->email }}', this)"
                                        title="Salin Email">
                                        <i class="bi bi-clipboard fs-6"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                @if(strtolower($roleName) == 'admin')
                                <span class="badge badge-role-admin px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="bi bi-shield-lock-fill me-1"></i> Admin
                                </span>
                                @else
                                <span class="badge badge-role-kasir px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="bi bi-person-badge me-1"></i> {{ ucfirst($roleName) }}
                                </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-soft-emerald px-2.5 py-1 rounded-pill fw-semibold small">
                                    <i class="bi bi-dot"></i> Aktif
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-edit-soft rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" title="Edit Akun">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <button type="button"
                                        class="btn btn-delete-soft rounded-circle d-inline-flex align-items-center justify-content-center"
                                        style="width: 34px; height: 34px;"
                                        title="Hapus User"
                                        onclick="triggerDeletePopup('{{ $user->id }}', '{{ $user->name }}')">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>

                                    {{-- Hidden Delete Form untuk dipanggil SweetAlert --}}
                                    <form id="deleteForm-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people text-secondary fs-1 d-block mb-2"></i>
                                <span>Tidak ada data user yang ditemukan.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION FOOTER --}}
        @if(method_exists($users, 'hasPages') && $users->hasPages())
        <div class="card-footer bg-white border-0 px-4 py-3 border-top">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span class="small text-muted">
                    Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
                </span>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
        @endif

    </div>

</div>

{{-- SCRIPT SWEETALERT2 POP-UP KONFIRMASI HAPUS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function triggerDeletePopup(userId, userName) {
        Swal.fire({
            title: 'Hapus User?',
            text: `Apakah Anda yakin ingin menghapus "${userName}"? Data ini tidak bisa dikembalikan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'rounded-pill px-4',
                cancelButton: 'rounded-pill px-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`deleteForm-${userId}`).submit();
            }
        });
    }

    function copyToClipboard(text, btnElement) {
        navigator.clipboard.writeText(text).then(() => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });

            Toast.fire({
                icon: 'success',
                title: 'Email berhasil disalin'
            });

            const icon = btnElement.querySelector('i');
            icon.className = 'bi bi-check2 text-success fs-6';
            setTimeout(() => {
                icon.className = 'bi bi-clipboard fs-6';
            }, 1500);
        });
    }
</script>

@endsection