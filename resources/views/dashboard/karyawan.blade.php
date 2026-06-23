<x-app-layout>
@section('title', 'Dashboard Karyawan')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap');

    :root {
        --oti-red: #E53935;
        --oti-yellow: #FFC107;
        --oti-dark: #212121;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    h1, h2, h3, h4, h5, h6,
    .fw-heading {
        font-family: 'Poppins', sans-serif;
    }

    .oti-card {
        background: #ffffff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(33,33,33,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .oti-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(33,33,33,0.10);
    }

    .oti-stat {
        font-size: 2rem;
        font-weight: 800;
        font-family: 'Poppins', sans-serif;
        line-height: 1.2;
    }

    .oti-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: var(--oti-red);
        border: 2px solid var(--oti-red);
        color: #fff;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .oti-btn-primary:hover {
        background: #c62828;
        border-color: #c62828;
        color: #fff;
    }
    .oti-btn-primary.large {
        padding: 1rem 2rem;
        font-size: 1.1rem;
        border-radius: 14px;
    }

    .oti-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: var(--oti-yellow);
        border: 2px solid var(--oti-yellow);
        color: var(--oti-dark);
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .oti-btn-secondary:hover {
        background: #ffb300;
        border-color: #ffb300;
        color: var(--oti-dark);
    }

    .oti-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: transparent;
        border: 2px solid var(--oti-red);
        color: var(--oti-red);
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.6rem 1.25rem;
        border-radius: 12px;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .oti-btn-outline:hover {
        background: var(--oti-red);
        color: #fff;
    }

    .oti-badge-hadir {
        background: #e8f5e9;
        color: #2e7d32;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 50px;
        font-size: 0.8rem;
    }
    .oti-badge-terlambat {
        background: #fff8e1;
        color: #f57f17;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 50px;
        font-size: 0.8rem;
    }
    .oti-badge-alpha {
        background: #ffebee;
        color: #c62828;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 50px;
        font-size: 0.8rem;
    }
    .oti-badge-cuti {
        background: #e3f2fd;
        color: #1565c0;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 50px;
        font-size: 0.8rem;
    }
</style>

<div class="row g-4">
    {{-- Greeting --}}
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h1 class="fw-heading fw-bold mb-0" style="font-size: 1.75rem;">
                    Halo, {{ $user->name }} 👋
                </h1>
                <p class="text-muted mb-0" style="font-size: 0.95rem;">
                    <i class="bi bi-calendar3 me-1"></i>{{ $today->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background:var(--oti-red);font-family:'Poppins',sans-serif;font-weight:600;font-size:0.85rem;">
                <i class="bi bi-person-badge me-1"></i>{{ ucfirst($user->role) }}
            </span>
        </div>
    </div>

    {{-- Quick Info Cards --}}
    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 h-100">
            <div class="d-flex align-items-center gap-3 h-100">
                <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle" style="width:48px;height:48px;background:#ffebee;color:var(--oti-red);font-size:1.5rem;">
                    <i class="bi bi-clock"></i>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size:0.7rem;letter-spacing:0.5px;">Shift Hari Ini</small>
                    @if($todayShift)
                        <div class="oti-stat" style="font-size:1.15rem;">{{ $todayShift->start_time->format('H:i') }} - {{ $todayShift->end_time->format('H:i') }}</div>
                    @else
                        <div class="oti-stat" style="font-size:1rem;font-weight:600;color:#9e9e9e;">Tidak ada shift</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 h-100">
            <div class="d-flex align-items-center gap-3 h-100">
                <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle" style="width:48px;height:48px;background:#e8f5e9;color:#2e7d32;font-size:1.5rem;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size:0.7rem;letter-spacing:0.5px;">Status Kehadiran</small>
                    @if($user->hasCheckedInToday())
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="oti-badge-hadir"><i class="bi bi-check-lg me-1"></i>Sudah Check In</span>
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="oti-badge-alpha" style="background:#fff3e0;color:#e65100;"><i class="bi bi-x-lg me-1"></i>Belum Check In</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 h-100">
            <div class="d-flex align-items-center gap-3 h-100">
                <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle" style="width:48px;height:48px;background:#fff8e1;color:#f57f17;font-size:1.5rem;">
                    <i class="bi bi-calendar-heart"></i>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size:0.7rem;letter-spacing:0.5px;">Sisa Cuti</small>
                    <div class="oti-stat">{{ $sisaCuti }} <small style="font-size:0.7rem;font-weight:500;font-family:'Inter',sans-serif;color:#757575;">Hari</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 h-100">
            <div class="d-flex align-items-center gap-3 h-100">
                <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle" style="width:48px;height:48px;background:#e3f2fd;color:#1565c0;font-size:1.5rem;">
                    <i class="bi bi-trophy"></i>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size:0.7rem;letter-spacing:0.5px;">Skor Kinerja</small>
                    <div class="oti-stat">{{ $skorKinerja }} <small style="font-size:0.7rem;font-weight:500;font-family:'Inter',sans-serif;color:#757575;">pts</small></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-12">
        <div class="oti-card p-4">
            <h5 class="fw-heading fw-bold mb-3"><i class="bi bi-lightning-charge me-2" style="color:var(--oti-yellow);"></i>Aksi Cepat</h5>
            <div class="row g-3">
                @if(!$user->hasCheckedInToday())
                    <div class="col-6 col-md-3">
                        <a href="{{ route('attendance.index') }}" class="oti-btn-primary large w-100">
                            <i class="bi bi-box-arrow-in-right"></i>Check In
                        </a>
                    </div>
                @endif
                @if($user->hasCheckedInToday() && !$user->hasCheckedOutToday())
                    <div class="col-6 col-md-3">
                        <a href="{{ route('attendance.index') }}" class="oti-btn-secondary large w-100">
                            <i class="bi bi-box-arrow-right"></i>Check Out
                        </a>
                    </div>
                @endif
                <div class="col-6 col-md-3">
                    <a href="{{ route('leaves.create') }}" class="oti-btn-outline w-100">
                        <i class="bi bi-send"></i>Ajukan Cuti
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('shift-swaps.create') }}" class="oti-btn-outline w-100">
                        <i class="bi bi-arrow-left-right"></i>Tukar Shift
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Attendances --}}
    <div class="col-md-7">
        <div class="oti-card p-0 h-100">
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="fw-heading fw-bold mb-0"><i class="bi bi-journal-check me-2" style="color:var(--oti-red);"></i>Riwayat Absensi 7 Hari Terakhir</h5>
            </div>
            <div class="p-0">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr style="background:#fafafa;color:#757575;font-size:0.8rem;text-transform:uppercase;letter-spacing:0.5px;">
                                <th class="py-3 ps-3">Tanggal</th>
                                <th class="py-3">Shift</th>
                                <th class="py-3">Masuk</th>
                                <th class="py-3">Pulang</th>
                                <th class="py-3 pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $att)
                                <tr style="border-bottom:1px solid #f0f0f0;">
                                    <td class="py-3 ps-3 fw-semibold">{{ $att->created_at->translatedFormat('D, d M') }}</td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark">{{ $att->shift?->start_time?->format('H:i') ?? '--' }} - {{ $att->shift?->end_time?->format('H:i') ?? '--' }}</span>
                                    </td>
                                    <td class="py-3">{{ $att->check_in ? $att->check_in->format('H:i') : '-' }}</td>
                                    <td class="py-3">{{ $att->check_out ? $att->check_out->format('H:i') : '-' }}</td>
                                    <td class="py-3 pe-3">
                                        @php
                                            $map = ['hadir' => 'HADIR', 'terlambat' => 'TERLAMBAT', 'alpha' => 'ALPHA', 'cuti' => 'CUTI'];
                                            $cls = ['hadir' => 'oti-badge-hadir', 'terlambat' => 'oti-badge-terlambat', 'alpha' => 'oti-badge-alpha', 'cuti' => 'oti-badge-cuti'];
                                        @endphp
                                        @if($att->status && isset($map[$att->status]))
                                            <span class="{{ $cls[$att->status] }}">{{ $map[$att->status] }}</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Belum ada data absensi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Next Week Shifts --}}
    <div class="col-md-5">
        <div class="oti-card p-0 h-100">
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="fw-heading fw-bold mb-0"><i class="bi bi-calendar-week me-2" style="color:var(--oti-yellow);"></i>Shift Minggu Depan</h5>
            </div>
            <div class="p-3">
                @forelse($nextWeekShifts as $shift)
                    <div class="d-flex align-items-center py-2 px-2 rounded mb-1" style="border-left:4px solid var(--oti-red);background:#fafafa;">
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="font-size:0.9rem;">{{ $shift->date->translatedFormat('l, d M') }}</div>
                            <small class="text-muted">{{ $shift->start_time->format('H:i') }} - {{ $shift->end_time->format('H:i') }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        Belum ada jadwal shift minggu depan
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</x-app-layout>
