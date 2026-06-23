<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'OWMS')) - OTI Workforce Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @auth
        {{-- Sidebar Overlay --}}
        <div class="oti-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        {{-- Sidebar --}}
        <aside class="oti-sidebar" id="sidebar">
            <div class="brand">
                <i class="bi bi-egg-fried" style="color: var(--oti-yellow);"></i>
                OWMS
                <span style="font-size:0.6rem; font-weight:400; opacity:0.6; margin-left:auto;">v1.0</span>
            </div>

            <div class="nav-section">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section">Operasional</div>
            <a href="{{ route('shifts.index') }}" class="nav-item {{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Jadwal Shift
            </a>
            <a href="{{ route('attendance.index') }}" class="nav-item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> Absensi
            </a>
            <a href="{{ route('leaves.index') }}" class="nav-item {{ request()->routeIs('leaves.*') && !request()->routeIs('leaves.approval') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Cuti
                @auth
                    @if(Auth::user()->isKaryawan() && \App\Models\Leave::pending()->where('user_id', Auth::id())->count() > 0)
                        <span class="badge rounded-pill ms-auto" style="background:var(--oti-yellow);color:var(--oti-dark);font-size:0.6rem;">{{ \App\Models\Leave::pending()->where('user_id', Auth::id())->count() }}</span>
                    @endif
                @endauth
            </a>
            <a href="{{ route('shift-swaps.index') }}" class="nav-item {{ request()->routeIs('shift-swaps.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Tukar Shift
            </a>

            @role('hrd', 'kepala_cabang')
            <div class="nav-section">Manajemen</div>
            @php
                $pendingLeaveCount = \App\Models\Leave::pending()
                    ->when(Auth::user()->isKepalaCabang(), fn($q) => $q->ofBranch(Auth::user()->branch_id))
                    ->count();
                $pendingSwapCount = \App\Models\ShiftSwap::pending()
                    ->when(Auth::user()->isKepalaCabang(), fn($q) => $q->whereHas('requester', fn($q2) => $q2->where('branch_id', Auth::user()->branch_id)))
                    ->count();
                $totalPending = $pendingLeaveCount + $pendingSwapCount;
            @endphp
            <a href="{{ route('leaves.approval') }}" class="nav-item {{ request()->routeIs('leaves.approval') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Persetujuan
                @if($totalPending > 0)
                    <span class="badge rounded-pill ms-auto" style="background:var(--oti-red);font-size:0.6rem;">{{ $totalPending }}</span>
                @endif
            </a>
            <a href="{{ route('payroll.index') }}" class="nav-item {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i> Payroll
            </a>
            @endrole

            @role('hrd')
            <div class="nav-section">Pengaturan</div>
            <a href="{{ route('branches.index') }}" class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Cabang
            </a>
            <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Karyawan
            </a>
            <a href="{{ route('holidays.index') }}" class="nav-item {{ request()->routeIs('holidays.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-heart"></i> Hari Libur
            </a>
            <a href="{{ route('attendance-sessions.index') }}" class="nav-item {{ request()->routeIs('attendance-sessions.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Sesi Absensi
            </a>
            @endrole
        </aside>

        {{-- Topbar --}}
        <header class="oti-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">@yield('breadcrumb')</ol>
                </nav>
            </div>
            <div class="user-dropdown dropdown">
                <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <div class="avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block text-end">
                        <div style="font-size:0.85rem; font-weight:600; line-height:1.2;">{{ Auth::user()->name }}</div>
                        <div style="font-size:0.7rem; color:#6c757d;">
                            <span class="badge bg-danger" style="font-size:0.6rem; font-weight:500;">
                                {{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }}
                            </span>
                            @if(Auth::user()->branch)
                                · {{ Auth::user()->branch->name }}
                            @endif
                        </div>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:10px; border:none; min-width:200px;">
                    @if(Auth::user()->branch)
                        <li><span class="dropdown-item-text small text-muted">
                            <i class="bi bi-building me-1"></i>{{ Auth::user()->branch->name }}
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                    @endif
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="oti-main">
            <div class="oti-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show oti-card" style="border-left:4px solid var(--success);">
                        <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show oti-card" style="border-left:4px solid var(--danger);">
                        <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                {{ $slot }}
            </div>
        </main>

        {{-- Bottom Navigation (Mobile) --}}
        <nav class="oti-bottom-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i><span>Home</span>
            </a>
            <a href="{{ route('shifts.index') }}" class="{{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i><span>Shift</span>
            </a>
            <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt-fill"></i><span>Absensi</span>
            </a>
            <a href="{{ route('leaves.index') }}" class="{{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i><span>Pengajuan</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-fill"></i><span>Profil</span>
            </a>
        </nav>

        {{-- Floating Check-In Button (Karyawan only) --}}
        @if(Auth::user()->isKaryawan())
            <button class="oti-fab" onclick="window.location.href='{{ route('attendance.index') }}'" title="Check In">
                <i class="bi bi-check-lg"></i>
            </button>
        @endif

        <script>
            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('show');
                document.getElementById('sidebarOverlay').classList.toggle('show');
            }
        </script>
        @stack('scripts')
    @else
        {{-- Guest layout for login/register --}}
        <div class="container-fluid vh-100 d-flex" style="background: var(--bg);">
            <div class="row w-100 m-0">
                <div class="col-lg-6 d-none d-lg-flex flex-column align-items-center justify-content-center p-5" style="background: linear-gradient(135deg, var(--oti-dark) 0%, #424242 100%);">
                    <div class="text-center mb-4">
                        <h1 class="font-heading text-white" style="font-size:3rem;">
                            <i class="bi bi-egg-fried" style="color:var(--oti-yellow);"></i>
                        </h1>
                        <h2 class="font-heading text-white mt-3" style="font-weight:700;">OTI Fried Chicken</h2>
                        <p class="text-white-50 mt-2" style="font-size:1.1rem;">Workforce Management System</p>
                    </div>
                    <div style="max-width:400px;">
                        <div class="d-flex gap-3 text-white-50 mb-3">
                            <div class="text-center p-3" style="background:rgba(255,255,255,0.05); border-radius:12px; flex:1;">
                                <i class="bi bi-people fs-3"></i>
                                <div class="small mt-1">29 Cabang</div>
                            </div>
                            <div class="text-center p-3" style="background:rgba(255,255,255,0.05); border-radius:12px; flex:1;">
                                <i class="bi bi-clock fs-3"></i>
                                <div class="small mt-1">Shift Management</div>
                            </div>
                            <div class="text-center p-3" style="background:rgba(255,255,255,0.05); border-radius:12px; flex:1;">
                                <i class="bi bi-geo-alt fs-3"></i>
                                <div class="small mt-1">GPS Absensi</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                    <div style="width:100%; max-width:420px;">
                        <div class="text-center mb-4 d-lg-none">
                            <h1 class="font-heading" style="color:var(--oti-red); font-weight:700;">
                                <i class="bi bi-egg-fried"></i> OWMS
                            </h1>
                        </div>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    @endauth
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
