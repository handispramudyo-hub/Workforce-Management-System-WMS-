<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'OWMS') }} - OTI Workforce Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-vh-100 bg-light">
        @auth
            <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                        <i class="bi bi-egg-fried me-1"></i>OWMS
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                                </a>
                            </li>

                            @role('hrd', 'kepala_cabang', 'karyawan')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('shifts.*') ? 'active' : '' }}" href="{{ route('shifts.index') }}">
                                        <i class="bi bi-calendar3 me-1"></i>Jadwal Shift
                                    </a>
                                </li>
                            @endrole

                            @role('hrd', 'kepala_cabang', 'karyawan')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                                        <i class="bi bi-geo-alt me-1"></i>Absensi
                                    </a>
                                </li>
                            @endrole

                            @role('hrd', 'kepala_cabang', 'karyawan')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ request()->routeIs('leaves.*', 'shift-swaps.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                                        <i class="bi bi-file-earmark-text me-1"></i>Pengajuan
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('leaves.index') }}">Cuti</a></li>
                                        <li><a class="dropdown-item" href="{{ route('shift-swaps.index') }}">Tukar Shift</a></li>
                                        @role('kepala_cabang', 'hrd')
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-warning" href="{{ route('leaves.approval') }}">
                                                <i class="bi bi-clock-history me-1"></i>Persetujuan Cuti
                                            </a></li>
                                        @endrole
                                    </ul>
                                </li>
                            @endrole

                            @role('hrd', 'kepala_cabang')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                                        <i class="bi bi-cash-stack me-1"></i>Laporan Payroll
                                    </a>
                                </li>
                            @endrole

                            @role('hrd')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ request()->routeIs('branches.*', 'employees.*', 'holidays.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                                        <i class="bi bi-gear me-1"></i>Pengaturan
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('branches.index') }}">Data Cabang</a></li>
                                        <li><a class="dropdown-item" href="{{ route('employees.index') }}">Data Karyawan</a></li>
                                        <li><a class="dropdown-item" href="{{ route('holidays.index') }}">Hari Libur Nasional</a></li>
                                    </ul>
                                </li>
                            @endrole
                        </ul>

                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ Auth::user()->name }}
                                    <span class="badge bg-light text-danger ms-1" style="font-size: 0.65rem;">{{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->branch)
                                        <li><span class="dropdown-item-text text-muted small">
                                            <i class="bi bi-building me-1"></i>{{ Auth::user()->branch->name }}
                                        </span></li>
                                        <li><hr class="dropdown-divider"></li>
                                    @endif
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-gear me-1"></i>Profil Saya
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        @endauth

        <main class="py-3">
            <div class="container-fluid px-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                {{ $slot }}
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
