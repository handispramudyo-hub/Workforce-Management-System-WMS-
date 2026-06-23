@section('title', 'Absensi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Absensi</li>
@endsection

<x-app-layout>
    {{-- Session Management Card --}}
    <div class="oti-card mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-2" style="background: rgba(13,202,240,0.1);">
                    <i class="bi bi-clock-history fs-4" style="color: #0dcaf0;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                        Buka / Tutup Absensi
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
                    <i class="bi bi-gear me-1"></i>Kelola Sesi
                </a>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="oti-card p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#E3F2FD;color:#1565C0;font-size:1.5rem;">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $scheduledCount }}</div>
                    <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Jadwal Hari Ini</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="oti-card p-3 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#E8F5E9;color:#2E7D32;font-size:1.5rem;">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $checkedInCount }}</div>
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
                    <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $lateCount }}</div>
                    <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Terlambat</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="oti-card mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Cabang</label>
                <select name="branch_id" class="form-select form-select-sm">
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn oti-btn-primary" style="padding:6px 20px;font-size:0.85rem;">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('attendance.index') }}" class="btn oti-btn-outline w-100" style="padding:6px 20px;font-size:0.85rem;">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Recap Table --}}
    <div class="oti-card p-0">
        <div class="table-responsive">
            <table class="oti-table mb-0">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Cabang</th>
                        <th>Shift</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th>Jarak</th>
                        <th>Telat (mnt)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="fw-semibold">{{ $att->user->name }}</td>
                            <td><span class="small">{{ $att->branch?->name ?? '-' }}</span></td>
                            <td class="small">{{ substr($att->shift->start_time, 0, 5) }} - {{ substr($att->shift->end_time, 0, 5) }}</td>
                            <td class="small">{{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('H:i:s') : '-' }}</td>
                            <td class="small">{{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('H:i:s') : '-' }}</td>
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
                                @if($att->check_in_distance_meters !== null)
                                    {{ number_format($att->check_in_distance_meters, 0) }}m
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($att->late_minutes > 0)
                                    <span class="fw-semibold" style="color:#F57F17;">{{ $att->late_minutes }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data kehadiran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
