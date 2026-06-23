<x-app-layout>
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold text-danger mb-1"><i class="bi bi-calendar3 me-2"></i>Kelola Jadwal Shift</h4>
            <p class="text-muted mb-0">{{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</p>
        </div>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            <div class="btn-group">
                <a href="{{ route('shifts.index', ['week' => 'this']) }}" class="btn btn-sm {{ $week === 'this' ? 'btn-danger' : 'btn-outline-danger' }}">Minggu Ini</a>
                <a href="{{ route('shifts.index', ['week' => 'next']) }}" class="btn btn-sm {{ $week === 'next' ? 'btn-danger' : 'btn-outline-danger' }}">Minggu Depan</a>
            </div>
            @if(isset($branches) && $branches->count() > 0)
                <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id='+this.value+'&week={{ $week }}'">
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>

    @if(count($warnings) > 0)
        <div class="alert alert-warning alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Peringatan Kapasitas:</strong>
            <ul class="mb-0 mt-2">
                @foreach($warnings as $w)
                    <li>{{ \Carbon\Carbon::parse($w['date'])->translatedFormat('l, d M') }} — Shift {{ $w['shift'] }}: hanya {{ $w['current'] }} orang (minimal {{ $w['required'] }})</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Jadwal Shift</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('shifts.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Karyawan</label>
                        <select name="user_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ ucfirst($emp->position) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Tanggal</label>
                        <input type="date" name="date" class="form-control form-control-sm" min="{{ today()->format('Y-m-d') }}" max="{{ $endDate->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Jam Mulai</label>
                        <input type="time" name="start_time" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Jam Selesai</label>
                        <input type="time" name="end_time" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-danger btn-sm w-100">Tambah Jadwal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="fw-bold mb-0"><i class="bi bi-list me-2"></i>Daftar Jadwal</h6>
        </div>
        <div class="card-body p-0">
            @forelse($shifts as $date => $dayShifts)
                <div class="border-bottom">
                    <div class="px-3 py-2 bg-light fw-semibold small">
                        {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                        @if(\Carbon\Carbon::parse($date)->isToday())
                            <span class="badge bg-danger ms-2">Hari Ini</span>
                        @endif
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr><th>Nama</th><th>Posisi</th><th>Jam</th><th>Tipe</th><th>Status</th><th></th></tr>
                            </thead>
                            <tbody>
                                @foreach($dayShifts as $shift)
                                    <tr>
                                        <td class="fw-semibold">{{ $shift->user->name }}</td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($shift->user->position) }}</span></td>
                                        <td>{{ $shift->start_time->format('H:i') }} - {{ $shift->end_time->format('H:i') }}</td>
                                        <td><span class="badge bg-info">{{ ucfirst($shift->shift_type) }}</span></td>
                                        <td>
                                            @if($shift->is_published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('shifts.destroy', $shift->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Belum ada jadwal shift.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
