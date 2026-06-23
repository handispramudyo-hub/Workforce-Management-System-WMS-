<x-app-layout>
@section('title', 'Kelola Shift')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('shifts.index') }}">Shift</a></li>
    <li class="breadcrumb-item active" aria-current="page">Kelola</li>
@endsection

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
    <div>
        <h4 class="fw-heading fw-bold mb-1" style="color:var(--oti-dark);">
            <i class="bi bi-calendar3 me-2" style="color:var(--oti-red);"></i>Kelola Jadwal Shift
        </h4>
        <p class="text-muted mb-0 small">
            <i class="bi bi-arrow-right-short me-1"></i>{{ $startDate->translatedFormat('l, d M') }} — {{ $endDate->translatedFormat('l, d M Y') }}
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <div class="btn-group" role="group">
            <a href="{{ route('shifts.index', ['week' => 'this', 'branch_id' => $branchId ?? '']) }}"
               class="oti-btn {{ $week === 'this' ? 'oti-btn-primary' : 'oti-btn-outline' }}"
               style="padding:0.5rem 1rem;font-size:0.85rem;">
                <i class="bi bi-chevron-left me-1"></i>Minggu Ini
            </a>
            <a href="{{ route('shifts.index', ['week' => 'next', 'branch_id' => $branchId ?? '']) }}"
               class="oti-btn {{ $week === 'next' ? 'oti-btn-primary' : 'oti-btn-outline' }}"
               style="padding:0.5rem 1rem;font-size:0.85rem;">
                Minggu Depan<i class="bi bi-chevron-right ms-1"></i>
            </a>
        </div>
        @if(isset($branches) && $branches->count() > 0)
            <select class="oti-btn oti-btn-outline" style="padding:0.5rem 1rem;font-size:0.85rem;border-radius:8px;font-family:'Inter',sans-serif;cursor:pointer;"
                    onchange="window.location.href='{{ route('shifts.index') }}?branch_id='+this.value+'&week={{ $week }}'">
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        @endif
    </div>
</div>

@if(!empty($warnings) && count($warnings) > 0)
    <div class="oti-card p-3 mb-4" style="border-left:4px solid var(--oti-red);background:#fff5f5;">
        <div class="d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill" style="color:var(--oti-red);font-size:1.25rem;flex-shrink:0;margin-top:2px;"></i>
            <div>
                <span class="fw-heading fw-bold" style="font-size:0.9rem;color:var(--oti-red);">Peringatan Kekurangan Karyawan</span>
                <ul class="mb-0 mt-2 ps-3" style="font-size:0.85rem;">
                    @foreach($warnings as $w)
                        <li class="mb-1">
                            <strong>{{ \Carbon\Carbon::parse($w['date'])->translatedFormat('l, d M') }}</strong> —
                            Shift {{ $w['shift'] }}:
                            <span class="fw-semibold" style="color:var(--oti-red);">{{ $w['current'] }}</span>
                            dari minimal
                            <span class="fw-semibold">{{ $w['required'] }}</span> orang
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="oti-card p-0 mb-4">
    <div class="card-header">
        <i class="bi bi-plus-circle me-2" style="color:var(--oti-yellow);"></i>Tambah Jadwal Shift
    </div>
    <div class="card-body">
        <form action="{{ route('shifts.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold small mb-1">Karyawan</label>
                    <select name="user_id" class="form-select form-select-sm" required style="border-radius:8px;font-family:'Inter',sans-serif;">
                        <option value="">— Pilih —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ ucfirst($emp->position) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold small mb-1">Tanggal</label>
                    <input type="date" name="date" class="form-control form-control-sm"
                           min="{{ today()->format('Y-m-d') }}"
                           max="{{ $endDate->format('Y-m-d') }}"
                           required style="border-radius:8px;font-family:'Inter',sans-serif;">
                </div>
                 <div class="col-md-2">
                     <label class="form-label fw-semibold small mb-1">Jam Mulai</label>
                     <input type="time" name="start_time" class="form-control form-control-sm"
                            required style="border-radius:8px;font-family:'Inter',sans-serif;">
                 </div>
                 <div class="col-md-2">
                     <label class="form-label fw-semibold small mb-1">Jam Selesai</label>
                     <input type="time" name="end_time" class="form-control form-control-sm"
                            required style="border-radius:8px;font-family:'Inter',sans-serif;">
                 </div>
                 <div class="col-md-2">
                     <label class="form-label fw-semibold small mb-1">Tipe Shift</label>
                     <select name="shift_type" class="form-select form-select-sm" style="border-radius:8px;font-family:'Inter',sans-serif;">
                         <option value="auto">Otomatis (dari jam)</option>
                         <option value="pagi">Pagi</option>
                         <option value="siang">Siang</option>
                         <option value="regular">Regular</option>
                     </select>
                 </div>
                 <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="oti-btn oti-btn-primary w-100" style="padding:0.5rem 1rem;font-size:0.9rem;">
                        <i class="bi bi-plus-lg"></i>Tambah Shift
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="oti-card p-0">
    <div class="card-header">
        <i class="bi bi-list me-2" style="color:var(--oti-red);"></i>Daftar Jadwal
    </div>
    <div class="card-body p-0">
        @forelse($shifts as $date => $dayShifts)
            <div class="border-bottom">
                <div class="px-3 py-2 d-flex align-items-center gap-2"
                     style="background:#fafafa;font-family:'Poppins',sans-serif;font-weight:600;font-size:0.85rem;">
                    <i class="bi bi-calendar-event" style="color:var(--oti-red);"></i>
                    {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                    @if(\Carbon\Carbon::parse($date)->isToday())
                        <span class="oti-badge-hadir" style="font-size:0.65rem;padding:2px 10px;">Hari Ini</span>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="oti-table">
                        <thead>
                             <tr>
                                 <th>Karyawan</th>
                                 <th>Shift</th>
                                 <th>Jam Mulai</th>
                                 <th>Jam Selesai</th>
                                 <th style="width:80px;">Aksi</th>
                             </tr>
                         </thead>
                        <tbody>
                            @foreach($dayShifts as $shift)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar" style="width:28px;height:28px;border-radius:50%;background:var(--oti-red);color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:600;flex-shrink:0;">
                                                {{ strtoupper(substr($shift->user->name, 0, 1)) }}
                                            </div>
                                            <span class="fw-semibold">{{ $shift->user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{!! $shift->shift_badge !!}</td>
                                     <td><span class="fw-semibold" style="font-family:'Inter',sans-serif;">{{ $shift->start_time->format('H:i') }}</span></td>
                                     <td><span class="fw-semibold" style="font-family:'Inter',sans-serif;">{{ $shift->end_time->format('H:i') }}</span></td>
                                    <td>
                                        <form action="{{ route('shifts.destroy', $shift->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus jadwal shift {{ $shift->user->name }} tanggal {{ \Carbon\Carbon::parse($date)->format('d M') }}?')">
                                            @csrf @method('DELETE')
                                            <button class="oti-btn oti-btn-outline"
                                                    style="padding:0.3rem 0.6rem;font-size:0.75rem;border-color:#ef9a9a;color:#c62828;"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-calendar-x" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                <p class="mb-0" style="font-family:'Inter',sans-serif;">Belum ada jadwal shift.</p>
            </div>
        @endforelse
    </div>
</div>
</x-app-layout>
