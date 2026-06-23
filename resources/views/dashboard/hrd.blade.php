@section('title', 'Dashboard HRD')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background: rgba(229,57,53,0.1);">
                    <i class="bi bi-speedometer2 fs-3" style="color: #E53935;"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        Dashboard HRD Pusat
                    </h4>
                    <p class="text-muted mb-0" style="font-family: 'Inter', sans-serif;">
                        <i class="bi bi-calendar3 me-1"></i>{{ $today->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col">
            <div class="oti-stat" style="border-left: 4px solid #E53935;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background: rgba(229,57,53,0.1);">
                        <i class="bi bi-people fs-4" style="color: #E53935;"></i>
                    </div>
                    <div>
                        <small class="text-uppercase fw-semibold" style="font-size: 11px; color: #757575; letter-spacing: 0.5px;">Total Karyawan Aktif</small>
                        <h3 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $totalKaryawan }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="oti-stat" style="border-left: 4px solid #0dcaf0;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background: rgba(13,202,240,0.1);">
                        <i class="bi bi-building fs-4" style="color: #0dcaf0;"></i>
                    </div>
                    <div>
                        <small class="text-uppercase fw-semibold" style="font-size: 11px; color: #757575; letter-spacing: 0.5px;">Cabang Aktif</small>
                        <h3 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $totalCabang }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="oti-stat" style="border-left: 4px solid #198754;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background: rgba(25,135,84,0.1);">
                        <i class="bi bi-check-circle fs-4" style="color: #198754;"></i>
                    </div>
                    <div>
                        <small class="text-uppercase fw-semibold" style="font-size: 11px; color: #757575; letter-spacing: 0.5px;">Hadir Hari Ini</small>
                        <h3 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $hadirHariIni }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="oti-stat" style="border-left: 4px solid #FFC107;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background: rgba(255,193,7,0.15);">
                        <i class="bi bi-clock fs-4" style="color: #FFC107;"></i>
                    </div>
                    <div>
                        <small class="text-uppercase fw-semibold" style="font-size: 11px; color: #757575; letter-spacing: 0.5px;">Terlambat</small>
                        <h3 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $terlambatHariIni }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="oti-stat" style="border-left: 4px solid #6f42c1;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-3" style="background: rgba(111,66,193,0.1);">
                        <i class="bi bi-inbox fs-4" style="color: #6f42c1;"></i>
                    </div>
                    <div>
                        <small class="text-uppercase fw-semibold" style="font-size: 11px; color: #757575; letter-spacing: 0.5px;">Pending</small>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge" style="background: #E53935;">Cuti {{ $pendingLeaves }}</span>
                            <span class="badge" style="background: #FFC107; color: #212121;">Swap {{ $pendingSwaps }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Action: Atur Sesi Absensi --}}
    <div class="oti-card mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background: rgba(13,202,240,0.1);">
                    <i class="bi bi-clock-history fs-4" style="color: #0dcaf0;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        Sesi Absensi Hari Ini
                    </h5>
                    <p class="text-muted small mb-0">
                        {{ $today->translatedFormat('l, d F Y') }}
                        @if($todaySession)
                            &middot; Check-In: {{ substr($todaySession->check_in_start, 0, 5) }}-{{ substr($todaySession->check_in_end, 0, 5) }}
                            &middot; Check-Out: {{ substr($todaySession->check_out_start, 0, 5) }}-{{ substr($todaySession->check_out_end, 0, 5) }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="d-flex gap-2">
                @if($todaySession)
                    <form action="{{ route('attendance-sessions.toggle', $todaySession) }}" method="POST"
                          onsubmit="return confirm('{{ $todaySession->is_active ? 'Tutup' : 'Buka' }} sesi absensi hari ini?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn {{ $todaySession->is_active ? 'btn-warning' : 'btn-success' }}">
                            <i class="bi {{ $todaySession->is_active ? 'bi-pause-circle' : 'bi-play-circle' }} me-1"></i>
                            {{ $todaySession->is_active ? 'Tutup Absen' : 'Buka Absen' }}
                        </button>
                    </form>
                    <a href="{{ route('attendance-sessions.edit', $todaySession) }}" class="btn btn-info text-white">
                        <i class="bi bi-pencil me-1"></i>Edit Sesi
                    </a>
                @else
                    <a href="{{ route('attendance-sessions.create') }}?date={{ $today->format('Y-m-d') }}" class="btn oti-btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Buka Absen Hari Ini
                    </a>
                @endif
                <a href="{{ route('attendance-sessions.index') }}" class="btn oti-btn-outline">
                    <i class="bi bi-gear me-1"></i>Atur Sesi
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="oti-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        <i class="bi bi-bar-chart-line me-2" style="color: #E53935;"></i>Progress Check-in Per Cabang
                    </h5>
                    <span class="badge rounded-pill" style="background: rgba(229,57,53,0.1); color: #E53935; font-size: 12px;">
                        {{ $branchStats->count() }} cabang
                    </span>
                </div>
                @forelse($branchStats as $branch)
                    @php
                        $pct = $branch->attendance_percentage;
                        if ($pct >= 80) {
                            $barColor = '#198754';
                            $barBg  = 'rgba(25,135,84,0.1)';
                        } elseif ($pct >= 50) {
                            $barColor = '#FFC107';
                            $barBg  = 'rgba(255,193,7,0.15)';
                        } else {
                            $barColor = '#E53935';
                            $barBg  = 'rgba(229,57,53,0.1)';
                        }
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small" style="font-family: 'Inter', sans-serif;">{{ $branch->name }}</span>
                            <span class="small fw-semibold" style="color: {{ $barColor }};">
                                {{ $branch->checked_in_today }}/{{ $branch->scheduled_today }} hadir ({{ $pct }}%)
                            </span>
                        </div>
                        <div class="oti-progress">
                            <div class="oti-progress-bar" style="width: {{ $pct }}%; background: {{ $barColor }};"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-emoji-frown fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">Belum ada data hari ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-5">
            <div class="oti-card mb-3">
                <h5 class="fw-bold mb-3" style="font-family: 'Poppins', sans-serif; color: #212121;">
                    <i class="bi bi-clipboard-check me-2" style="color: #0dcaf0;"></i>Ringkasan Kehadiran
                </h5>
                <div class="d-flex gap-3">
                    <div class="flex-fill text-center p-3 rounded-3" style="background: rgba(25,135,84,0.1);">
                        <i class="bi bi-check-circle-fill fs-3" style="color: #198754;"></i>
                        <h4 class="fw-bold mb-0 mt-2" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $hadirHariIni }}</h4>
                        <small class="text-muted">Hadir</small>
                    </div>
                    <div class="flex-fill text-center p-3 rounded-3" style="background: rgba(255,193,7,0.15);">
                        <i class="bi bi-clock-fill fs-3" style="color: #FFC107;"></i>
                        <h4 class="fw-bold mb-0 mt-2" style="font-family: 'Poppins', sans-serif; color: #212121;">{{ $terlambatHariIni }}</h4>
                        <small class="text-muted">Terlambat</small>
                    </div>
                </div>
            </div>
            <div class="oti-card">
                <h5 class="fw-bold mb-3" style="font-family: 'Poppins', sans-serif; color: #212121;">
                    <i class="bi bi-inboxes me-2" style="color: #FFC107;"></i>Persetujuan Pending
                </h5>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background: rgba(229,57,53,0.05);">
                        <div>
                            <i class="bi bi-calendar-x me-2" style="color: #E53935;"></i>
                            <span class="fw-semibold">Cuti Pending</span>
                        </div>
                        <span class="badge rounded-pill fs-6 px-3" style="background: #E53935;">{{ $pendingLeaves }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background: rgba(13,202,240,0.05);">
                        <div>
                            <i class="bi bi-arrow-left-right me-2" style="color: #0dcaf0;"></i>
                            <span class="fw-semibold">Tukar Shift Pending</span>
                        </div>
                        <span class="badge rounded-pill fs-6 px-3" style="background: #0dcaf0;">{{ $pendingSwaps }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
