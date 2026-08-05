@extends('layouts.app_no_sidebar')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    :root {
        --purple-glow: #8b5cf6;
        --purple-accent: #a855f7;
        --cyan-neon: #06b6d4;
        --emerald-glow: #10b981;
        --dark-card: #0f172a;
        --dark-body: #020617;
    }

    body {
        background-color: var(--dark-body) !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono {
        font-family: 'Fira Code', monospace !important;
    }

    /* MAIN GLASS CONTAINER */
    .cyber-profile-card {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(139, 92, 246, 0.25);
        border-radius: 24px;
        box-shadow: 0 0 50px rgba(139, 92, 246, 0.15);
        overflow: hidden;
        position: relative;
    }

    /* TERMINAL TOP BAR */
    .terminal-bar {
        background: rgba(30, 41, 59, 0.8);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 12px 20px;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    /* HEADER BANNER & AVATAR */
    .profile-hero-banner {
        background: linear-gradient(135deg, rgba(124, 58, 237, 0.4) 0%, rgba(168, 85, 247, 0.2) 100%);
        padding: 40px 20px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .cyber-avatar-ring {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        padding: 4px;
        background: linear-gradient(135deg, var(--cyan-neon), var(--purple-glow));
        box-shadow: 0 0 25px rgba(6, 182, 212, 0.4);
        position: relative;
        margin: 0 auto 16px;
    }

    .cyber-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        background: #0f172a;
    }

    /* TECH BADGES */
    .role-tag {
        background: rgba(139, 92, 246, 0.15);
        border: 1px solid var(--purple-glow);
        color: #c084fc;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }

    .pulse-online {
        width: 8px;
        height: 8px;
        background: var(--emerald-glow);
        border-radius: 50%;
        box-shadow: 0 0 10px var(--emerald-glow);
        display: inline-block;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }

    /* METRIC BOXES */
    .tech-box {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 14px;
        padding: 14px 18px;
        transition: all 0.3s ease;
    }

    .tech-box:hover {
        border-color: var(--purple-glow);
        background: rgba(139, 92, 246, 0.08);
        transform: translateY(-2px);
    }

    .tech-label {
        font-size: 0.68rem;
        color: #94a3b8;
        letter-spacing: 1px;
        margin-bottom: 4px;
    }

    .tech-value {
        color: #f1f5f9;
        font-weight: 600;
        font-size: 0.92rem;
    }

    /* CODE TERMINAL WINDOW */
    .code-editor-box {
        background: #020617;
        border: 1px solid rgba(51, 65, 85, 0.6);
        border-radius: 12px;
        padding: 16px;
        position: relative;
    }

    .code-line {
        color: #a7f3d0;
        font-size: 0.78rem;
        line-height: 1.6;
    }

    /* BUTTON GLOW */
    .btn-cyber-back {
        background: linear-gradient(135deg, var(--purple-glow) 0%, var(--purple-accent) 100%);
        color: white !important;
        border: none;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.88rem;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 20px rgba(139, 92, 246, 0.4);
        transition: all 0.3s ease;
    }

    .btn-cyber-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 30px rgba(168, 85, 247, 0.6);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <div class="cyber-profile-card">
                
                {{-- TERMINAL HEADER --}}
                <div class="terminal-bar d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-dot" style="background: #ef4444;"></span>
                        <span class="status-dot" style="background: #eab308;"></span>
                        <span class="status-dot" style="background: #22c55e;"></span>
                        <span class="font-mono text-muted ms-2" style="font-size: 0.72rem;">dev.profile // session_active</span>
                    </div>
                    <span class="font-mono text-emerald-400 d-flex align-items-center gap-2" style="font-size: 0.72rem; color: #34d399;">
                        <span class="pulse-online"></span> ONLINE
                    </span>
                </div>

                {{-- HERO / AVATAR SECTION --}}
                <div class="profile-hero-banner text-center">
                    <div class="cyber-avatar-ring">
                        @if ($user->photo && Illuminate\Support\Facades\Storage::disk('public')->exists($user->photo))
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Avatar" class="cyber-avatar-img">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0d1117&color=06b6d4&bold=true" alt="Avatar" class="cyber-avatar-img">
                        @endif
                    </div>

                    <h3 class="fw-extrabold text-white mb-2">{{ $user->name }}</h3>
                    <div class="d-flex justify-content-center align-items-center gap-2">
                        <span class="role-tag font-mono fw-semibold text-uppercase">
                            &lt;{{ $user->role->name ?? $user->role->NAME ?? (is_string($user->role) ? $user->role : 'Developer') }} /&gt;
                        </span>
                    </div>
                </div>

                {{-- DATA PARAMETERS --}}
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="font-mono text-muted uppercase" style="font-size: 0.72rem; letter-spacing: 1px;">// SYSTEM METRICS</span>
                        <span class="font-mono text-muted" style="font-size: 0.72rem;">UID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <div class="tech-box d-flex align-items-center gap-3">
                                <div class="p-2 rounded-3" style="background: rgba(6, 182, 212, 0.15); color: var(--cyan-neon);">
                                    <i class="bi bi-terminal-fill fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="tech-label font-mono">USER_EMAIL</div>
                                    <div class="tech-value font-mono text-truncate">{{ $user->email }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="tech-box d-flex align-items-center gap-3">
                                <div class="p-2 rounded-3" style="background: rgba(139, 92, 246, 0.15); color: var(--purple-glow);">
                                    <i class="bi bi-shield-check fs-5"></i>
                                </div>
                                <div>
                                    <div class="tech-label font-mono">PRIVILEGE</div>
                                    <div class="tech-value">{{ $user->role->name ?? $user->role->NAME ?? (is_string($user->role) ? $user->role : 'Standard') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="tech-box d-flex align-items-center gap-3">
                                <div class="p-2 rounded-3" style="background: rgba(16, 185, 129, 0.15); color: var(--emerald-glow);">
                                    <i class="bi bi-calendar2-code-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="tech-label font-mono">JOINED</div>
                                    <div class="tech-value font-mono">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RAW DATA JSON SNIPPET --}}
                    <div class="code-editor-box mb-4">
                        <div class="font-mono code-line">
                            <span style="color: #f472b6;">const</span> developer = {<br>
                            &nbsp;&nbsp;<span style="color: #38bdf8;">id</span>: <span style="color: #f59e0b;">{{ $user->id }}</span>,<br>
                            &nbsp;&nbsp;<span style="color: #38bdf8;">role</span>: <span style="color: #a7f3d0;">"{{ strtoupper($user->role->name ?? $user->role->NAME ?? (is_string($user->role) ? $user->role : 'User')) }}"</span>,<br>
                            &nbsp;&nbsp;<span style="color: #38bdf8;">status</span>: <span style="color: #a7f3d0;">"AUTHENTICATED"</span>,<br>
                            &nbsp;&nbsp;<span style="color: #38bdf8;">stack</span>: [<span style="color: #a7f3d0;">"Laravel"</span>, <span style="color: #a7f3d0;">"PHP"</span>, <span style="color: #a7f3d0;">"MySQL"</span>]<br>
                            };
                        </div>
                    </div>

                    {{-- BUTTON RETURN --}}
                    <div class="text-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-cyber-back w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-arrow-left-circle-fill fs-5"></i>
                            <span>RETURN TO DASHBOARD</span>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

{{-- SWEETALERT2 UNTUK POP-UP SUKSES --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            title: "SYSTEM_SUCCESS",
            text: "{{ session('success') }}",
            icon: "success",
            background: "#0f172a",
            color: "#06b6d4",
            confirmButtonColor: "#8b5cf6",
            confirmButtonText: "ACKNOWLEDGE",
            customClass: {
                popup: 'font-mono rounded-4 border border-info'
            }
        });
    });
</script>
@endif
@endsection