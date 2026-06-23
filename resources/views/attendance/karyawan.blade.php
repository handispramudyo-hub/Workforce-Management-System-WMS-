<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Kehadiran</h4>
        <form method="GET" class="d-flex gap-2 mt-2 mt-md-0">
            <select name="month" class="form-select form-select-sm" style="width:auto;">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm" style="width:auto;">
                @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button class="btn btn-sm btn-danger">Filter</button>
        </form>
    </div>

    <div class="row g-2 mb-4">
        <div class="col-3">
            <div class="card text-center p-2 border-success">
                <div class="text-success fw-bold">{{ $hadir }}</div>
                <small class="text-muted">Hadir</small>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center p-2 border-warning">
                <div class="text-warning fw-bold">{{ $terlambat }}</div>
                <small class="text-muted">Terlambat</small>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center p-2 border-danger">
                <div class="text-danger fw-bold">{{ $alpha }}</div>
                <small class="text-muted">Alpha</small>
            </div>
        </div>
        <div class="col-3">
            <div class="card text-center p-2 border-info">
                <div class="text-info fw-bold">{{ $totalLateMinutes }}'</div>
                <small class="text-muted">Total Telat</small>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal</th><th>Shift</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Telat</th><th>Lembur</th></tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>{{ $att->shift->date->format('d M Y') }}</td>
                            <td class="small">{{ $att->shift->start_time->format('H:i') }}-{{ $att->shift->end_time->format('H:i') }}</td>
                            <td>{{ $att->check_in ? $att->check_in->format('H:i:s') : '-' }}</td>
                            <td>{{ $att->check_out ? $att->check_out->format('H:i:s') : '-' }}</td>
                            <td>
                                @switch($att->status)
                                    @case('hadir') <span class="badge bg-success">Hadir</span> @break
                                    @case('terlambat') <span class="badge bg-warning text-dark">Terlambat</span> @break
                                    @case('alpha') <span class="badge bg-danger">Alpha</span> @break
                                    @default <span class="badge bg-secondary">{{ ucfirst($att->status) }}</span>
                                @endswitch
                            </td>
                            <td>{{ $att->late_minutes > 0 ? $att->late_minutes . ' mnt' : '-' }}</td>
                            <td>{{ $att->overtime_minutes > 0 ? $att->overtime_minutes . ' mnt' : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kehadiran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $attendances->appends(['month' => $month, 'year' => $year])->links() }}
        </div>
    </div>
</x-app-layout>
