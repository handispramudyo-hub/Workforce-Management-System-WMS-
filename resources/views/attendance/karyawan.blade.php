<x-app-layout>
@section('title', 'Absensi')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Riwayat Absensi</li>
@endsection

{{-- Session Status --}}
<div class="oti-card mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 p-2" style="background: {{ $todaySession?->is_active ? 'rgba(25,135,84,0.1)' : 'rgba(244,67,54,0.1)' }};">
                <i class="bi {{ $todaySession?->is_active ? 'bi-play-circle' : 'bi-pause-circle' }} fs-4" style="color: {{ $todaySession?->is_active ? '#198754' : '#F44336' }};"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; font-size:1rem;">
                    Status Absensi Hari Ini
                    @if($todaySession?->is_active)
                        <span class="oti-badge-hadir ms-2">Sedang Dibuka</span>
                    @else
                        <span class="oti-badge-alpha ms-2">Ditutup</span>
                    @endif
                </h5>
                @if($todaySession)
                    <p class="text-muted small mb-0">
                        Check-In: {{ substr($todaySession->check_in_start, 0, 5) }} - {{ substr($todaySession->check_in_end, 0, 5) }}
                        &middot; Check-Out: {{ substr($todaySession->check_out_start, 0, 5) }} - {{ substr($todaySession->check_out_end, 0, 5) }}
                        @if(!$todaySession->is_active)
                            &middot; <span class="text-danger fw-semibold">Menunggu HRD membuka absensi</span>
                        @endif
                    </p>
                @else
                    <p class="text-muted small mb-0">Belum ada sesi absensi untuk hari ini.</p>
                @endif
            </div>
        </div>
        <a href="{{ route('attendance.index') }}" class="btn oti-btn-outline" style="padding:6px 16px;font-size:0.85rem;">
            <i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang
        </a>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h4 class="fw-bold mb-0" style="font-family:'Poppins',sans-serif;">
        <i class="bi bi-clock-history me-2" style="color:var(--oti-red);"></i>Riwayat Absensi Saya
    </h4>
    <form method="GET" class="d-flex gap-2 mt-2 mt-md-0">
        <select name="month" class="form-select form-select-sm" style="width:auto;">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
            @endfor
        </select>
        <select name="year" class="form-select form-select-sm" style="width:auto;">
            @for($y = now()->year - 2; $y <= now()->year; $y++)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="oti-btn-primary" style="padding:6px 16px;font-size:0.85rem;">
            <i class="bi bi-funnel me-1"></i>Filter
        </button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#E8F5E9;color:#2E7D32;font-size:1.5rem;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $hadir }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Hadir</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#FFF8E1;color:#F57F17;font-size:1.5rem;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $terlambat }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Terlambat · {{ $totalLateMinutes }} menit total</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#FFEBEE;color:#C62828;font-size:1.5rem;">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $alpha }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Alpha</div>
            </div>
        </div>
    </div>
</div>

<div class="oti-card p-0">
    <div class="table-responsive">
        <table class="oti-table mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                    <tr>
                        <td class="fw-semibold">{{ $att->created_at->translatedFormat('d M Y') }}</td>
                        <td>{{ $att->shift->start_time->format('H:i') }} - {{ $att->shift->end_time->format('H:i') }}</td>
                        <td>{{ $att->check_in ? $att->check_in->format('H:i:s') : '-' }}</td>
                        <td>{{ $att->check_out ? $att->check_out->format('H:i:s') : '-' }}</td>
                        <td>
                            @php
                                $badgeMap = ['hadir' => 'oti-badge-hadir', 'terlambat' => 'oti-badge-terlambat', 'alpha' => 'oti-badge-alpha', 'cuti' => 'oti-badge-cuti'];
                                $labelMap = ['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'alpha' => 'Alpha', 'cuti' => 'Cuti'];
                            @endphp
                            @if($att->status && isset($badgeMap[$att->status]))
                                <span class="{{ $badgeMap[$att->status] }}">{{ $labelMap[$att->status] }}</span>
                            @else
                                <span class="oti-badge" style="background:#f0f0f0;color:#666;">{{ ucfirst($att->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($att->status === 'terlambat' && $att->late_minutes > 0)
                                <span class="fw-semibold" style="color:#F57F17;">
                                    <i class="bi bi-clock me-1"></i>{{ $att->late_minutes }} mnt
                                </span>
                            @elseif($att->status === 'terlambat')
                                <span class="fw-semibold" style="color:#F57F17;">Terlambat</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data kehadiran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($attendances, 'links'))
        <div class="p-3 border-top">
            {{ $attendances->appends(['month' => $month, 'year' => $year])->links() }}
        </div>
    @endif
</div>
</x-app-layout>
