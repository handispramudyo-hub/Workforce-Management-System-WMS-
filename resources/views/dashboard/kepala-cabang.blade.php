@php
    $pct = $scheduledToday > 0 ? round(($checkedInToday / $scheduledToday) * 100) : 0;
@endphp

<x-app-layout>
    @section('title', 'Dashboard — ' . $branch->name)

    @section('breadcrumb')
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent px-0 pt-1 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $branch->name }}</li>
            </ol>
        </nav>
    @endsection

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 mb-md-3 gap-2">
        <div>
            <h1 class="oti-page-title fw-bold mb-1" style="font-family: 'Poppins', sans-serif; color: #212121;">
                <i class="bi bi-speedometer2 me-2" style="color: #E53935;"></i>Dashboard — {{ $branch->name }}
            </h1>
            <p class="text-muted mb-0 small" style="font-family: 'Inter', sans-serif;">
                <i class="bi bi-calendar3 me-1"></i>{{ $today->translatedFormat('l, d F Y') }}
                <span class="mx-2">|</span>
                <i class="bi bi-people-fill me-1"></i>{{ $totalKaryawan }} Karyawan
            </p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="oti-card oti-stat border-0 rounded-4 h-100 p-3 p-xl-4" style="background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="oti-stat-icon rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background: #4CAF50; color: #fff; font-size: 1.4rem;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <div class="oti-stat-label small text-uppercase fw-semibold mb-0" style="color: #2E7D32; letter-spacing: 0.5px; font-family: 'Inter', sans-serif;">Hadir Hari Ini</div>
                        <div class="oti-stat-value fw-bold mt-1" style="font-size: 1.75rem; color: #1B5E20; font-family: 'Poppins', sans-serif;">{{ $checkedInToday }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="oti-card oti-stat border-0 rounded-4 h-100 p-3 p-xl-4" style="background: linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="oti-stat-icon rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background: #9E9E9E; color: #fff; font-size: 1.4rem;">
                        <i class="bi bi-person-x"></i>
                    </div>
                    <div>
                        <div class="oti-stat-label small text-uppercase fw-semibold mb-0" style="color: #616161; letter-spacing: 0.5px; font-family: 'Inter', sans-serif;">Belum Absen</div>
                        <div class="oti-stat-value fw-bold mt-1" style="font-size: 1.75rem; color: #424242; font-family: 'Poppins', sans-serif;">{{ $notCheckedIn }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="oti-card oti-stat border-0 rounded-4 h-100 p-3 p-xl-4" style="background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="oti-stat-icon rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background: #FF9800; color: #fff; font-size: 1.4rem;">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div>
                        <div class="oti-stat-label small text-uppercase fw-semibold mb-0" style="color: #E65100; letter-spacing: 0.5px; font-family: 'Inter', sans-serif;">Terlambat</div>
                        <div class="oti-stat-value fw-bold mt-1" style="font-size: 1.75rem; color: #BF360C; font-family: 'Poppins', sans-serif;">{{ $lateToday }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="oti-card oti-stat border-0 rounded-4 h-100 p-3 p-xl-4" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="oti-stat-icon rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 48px; height: 48px; background: #2196F3; color: #fff; font-size: 1.4rem;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <div class="oti-stat-label small text-uppercase fw-semibold mb-0" style="color: #1565C0; letter-spacing: 0.5px; font-family: 'Inter', sans-serif;">Pengajuan Pending</div>
                        <div class="oti-stat-value fw-bold mt-1" style="font-size: 1.75rem; color: #0D47A1; font-family: 'Poppins', sans-serif;">{{ $pendingLeaves + $pendingSwaps }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Pending Approvals --}}
    @if($pendingLeavesList->isNotEmpty() || $pendingSwapsList->isNotEmpty())
    <div class="row g-4 mb-4">
        @if($pendingLeavesList->isNotEmpty())
        <div class="col-lg-6">
            <div class="oti-card border-0 rounded-4 shadow-sm">
                <div class="d-flex align-items-center justify-content-between p-4 pb-2">
                    <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        <i class="bi bi-calendar-check me-2" style="color: #FFC107;"></i>Cuti Pending
                    </h5>
                    <a href="{{ route('leaves.approval') }}" class="small" style="color:var(--oti-red);">Lihat Semua</a>
                </div>
                <div class="p-4 pt-2">
                    @foreach($pendingLeavesList as $leave)
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-light">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:32px;height:32px;border-radius:50%;background:var(--oti-red);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.7rem;flex-shrink:0;">
                                    {{ strtoupper(substr($leave->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="small fw-semibold">{{ $leave->user->name }}</div>
                                    <div class="small text-muted">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M') }} ({{ $leave->total_days }} hr) · {{ ucfirst(str_replace('_', ' ', $leave->type)) }}</div>
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <form action="{{ route('leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm" style="background:#E8F5E9;color:#2E7D32;border:none;border-radius:6px;padding:4px 10px;" onclick="return confirm('Setujui cuti {{ $leave->user->name }}?')" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <button class="btn btn-sm" style="background:#FFEBEE;color:#C62828;border:none;border-radius:6px;padding:4px 10px;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}" title="Tolak">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        @include('leaves._reject_modal', ['leave' => $leave])
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        @if($pendingSwapsList->isNotEmpty())
        <div class="col-lg-6">
            <div class="oti-card border-0 rounded-4 shadow-sm">
                <div class="d-flex align-items-center justify-content-between p-4 pb-2">
                    <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        <i class="bi bi-arrow-left-right me-2" style="color: #2196F3;"></i>Tukar Shift Pending
                    </h5>
                    <a href="{{ route('shift-swaps.index') }}" class="small" style="color:var(--oti-red);">Lihat Semua</a>
                </div>
                <div class="p-4 pt-2">
                    @foreach($pendingSwapsList as $swap)
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-light">
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar" style="width:32px;height:32px;border-radius:50%;background:#2196F3;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.7rem;flex-shrink:0;">
                                    {{ strtoupper(substr($swap->requester->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="small fw-semibold">{{ $swap->requester->name }} ↔ {{ $swap->target->name }}</div>
                                    <div class="small text-muted">
                                        {{ $swap->requesterShift->date->format('d M') }} {{ substr($swap->requesterShift->start_time, 0, 5) }} &rarr;
                                        {{ $swap->targetShift->date->format('d M') }} {{ substr($swap->targetShift->start_time, 0, 5) }}
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <form action="{{ route('shift-swaps.approve', $swap) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm" style="background:#E8F5E9;color:#2E7D32;border:none;border-radius:6px;padding:4px 10px;" onclick="return confirm('Setujui tukar shift ini?')" title="Setujui">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <form action="{{ route('shift-swaps.reject', $swap) }}" method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm" style="background:#FFEBEE;color:#C62828;border:none;border-radius:6px;padding:4px 10px;" onclick="return confirm('Tolak tukar shift ini?')" title="Tolak">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Main Row --}}
    <div class="row g-4">
        {{-- Kehadiran Real Time --}}
        <div class="col-lg-7">
            <div class="oti-card border-0 rounded-4 shadow-sm h-100" style="background: #fff;">
                <div class="card-header bg-transparent border-bottom-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1" style="font-family: 'Poppins', sans-serif; color: #212121;">
                            <i class="bi bi-clipboard-data me-2" style="color: #E53935;"></i>Kehadiran Real Time
                        </h5>
                        <p class="text-muted small mb-0" style="font-family: 'Inter', sans-serif;">
                            {{ $checkedInToday }} dari {{ $scheduledToday }} karyawan sudah absen
                        </p>
                    </div>
                    <span class="oti-badge-primary badge rounded-pill px-3 py-2 fw-semibold" style="background: #E53935; color: #fff; font-family: 'Inter', sans-serif;">
                        {{ $pct }}%
                    </span>
                </div>
                <div class="card-body px-4 pb-4">
                    {{-- Progress Bar --}}
                    <div class="progress mb-4" style="height: 10px; border-radius: 8px; background: #F5F5F5;">
                        <div class="progress-bar rounded-pill" role="progressbar"
                             style="width: {{ $pct }}%; background: linear-gradient(90deg, #E53935 0%, #FFC107 100%);"
                             aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="d-flex gap-4 mb-3 small">
                        <div><span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #E53935;"></span>Hadir: <strong>{{ $checkedInToday }}</strong></div>
                        <div><span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #FFC107;"></span>Belum: <strong>{{ $notCheckedIn }}</strong></div>
                        <div><span class="d-inline-block rounded-circle me-1" style="width: 10px; height: 10px; background: #9E9E9E;"></span>Terlambat: <strong>{{ $lateToday }}</strong></div>
                    </div>

                    {{-- Absent List --}}
                    @if($notCheckedIn > 0)
                        <h6 class="fw-semibold mb-2" style="font-family: 'Inter', sans-serif; color: #616161;">
                            <i class="bi bi-exclamation-triangle me-1" style="color: #FFC107;"></i>Belum Check-in
                        </h6>
                        <div class="list-group list-group-flush" style="max-height: 260px; overflow-y: auto;">
                            @foreach($absentEmployees as $emp)
                                <div class="list-group-item d-flex align-items-center gap-3 px-0 border-start-0 border-end-0">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                         style="width: 36px; height: 36px; background: #E53935; font-size: 0.8rem; font-family: 'Poppins', sans-serif;">
                                        {{ substr($emp->name, 0, 1) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small" style="font-family: 'Inter', sans-serif;">{{ $emp->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem; font-family: 'Inter', sans-serif;">
                                            {{ ucfirst($emp->position ?? 'Karyawan') }}
                                        </div>
                                    </div>
                                    <span class="oti-badge-secondary badge rounded-pill px-3 py-1" style="background: #FFF3E0; color: #E65100; font-family: 'Inter', sans-serif;">
                                        <i class="bi bi-clock me-1"></i>Belum
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="mb-2" style="font-size: 2.5rem; color: #4CAF50;"><i class="bi bi-check-all"></i></div>
                            <p class="fw-semibold mb-0" style="color: #2E7D32; font-family: 'Inter', sans-serif;">Semua karyawan sudah check-in!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Approval Center --}}
        <div class="col-lg-5">
            <div class="oti-card border-0 rounded-4 shadow-sm h-100" style="background: #fff;">
                <div class="card-header bg-transparent border-bottom-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-1" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        <i class="bi bi-check2-square me-2" style="color: #FFC107;"></i>Persetujuan Pending
                    </h5>
                    <p class="text-muted small mb-0" style="font-family: 'Inter', sans-serif;">Pengajuan yang menunggu persetujuan</p>
                </div>
                <div class="card-body px-4 pb-4 d-flex flex-column">
                    {{-- Pending Items --}}
                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #FFC107; color: #fff; font-size: 1.2rem;">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-family: 'Inter', sans-serif;">Cuti</div>
                                    <small class="text-muted" style="font-family: 'Inter', sans-serif;">Pengajuan cuti pending</small>
                                </div>
                            </div>
                            <span class="oti-badge-warning badge rounded-pill fs-6 px-3 py-2" style="background: #E53935; color: #fff; font-family: 'Poppins', sans-serif;">
                                {{ $pendingLeaves }}
                            </span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #2196F3; color: #fff; font-size: 1.2rem;">
                                    <i class="bi bi-arrow-left-right"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-family: 'Inter', sans-serif;">Tukar Shift</div>
                                    <small class="text-muted" style="font-family: 'Inter', sans-serif;">Permintaan tukar shift</small>
                                </div>
                            </div>
                            <span class="oti-badge-info badge rounded-pill fs-6 px-3 py-2" style="background: #E53935; color: #fff; font-family: 'Poppins', sans-serif;">
                                {{ $pendingSwaps }}
                            </span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('leaves.approval') }}" class="oti-btn-outline btn w-100 rounded-pill py-2 fw-semibold"
                           style="border: 2px solid #E53935; color: #E53935; font-family: 'Inter', sans-serif; transition: all 0.2s;">
                            <i class="bi bi-file-earmark-text me-2"></i>Lihat Pengajuan Cuti
                        </a>
                        <a href="{{ route('shift-swaps.index') }}" class="oti-btn-outline btn w-100 rounded-pill py-2 fw-semibold"
                           style="border: 2px solid #FFC107; color: #FFC107; font-family: 'Inter', sans-serif; transition: all 0.2s;">
                            <i class="bi bi-arrow-left-right me-2"></i>Lihat Tukar Shift
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary Row --}}
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="oti-card border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #212121 0%, #424242 100%);">
                <div class="row g-0 align-items-center">
                    <div class="col-md-8 p-4 p-md-5">
                        <h5 class="fw-bold mb-2" style="font-family: 'Poppins', sans-serif; color: #FFC107;">
                            <i class="bi bi-graph-up-arrow me-2"></i>Bulan Ini
                        </h5>
                        <p class="mb-0" style="color: #BDBDBD; font-family: 'Inter', sans-serif;">
                            Total keterlambatan selama {{ $today->translatedFormat('F Y') }}
                        </p>
                    </div>
                    <div class="col-md-4 p-4 p-md-5 text-md-end">
                        <div class="d-flex flex-column">
                            <span class="display-4 fw-bold" style="color: #FFC107; font-family: 'Poppins', sans-serif; line-height: 1;">{{ $monthlyLate }}</span>
                            <span class="small" style="color: #9E9E9E; font-family: 'Inter', sans-serif;">Keterlambatan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
