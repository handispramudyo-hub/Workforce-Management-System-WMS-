<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-people me-2"></i>Rekap Kehadiran</h4>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            @if(isset($branches) && $branches->count() > 0)
                <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id='+this.value+'&date={{ $date }}'">
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            @endif
            <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" style="width:auto;" onchange="window.location.href='?branch_id={{ $branchId }}&date='+this.value">
        </div>
    </div>

    <div class="row g-2 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <div class="text-muted small">Dijadwalkan</div>
                <div class="fw-bold fs-4">{{ $scheduledCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <div class="text-muted small">Sudah Check-in</div>
                <div class="fw-bold fs-4 text-success">{{ $checkedInCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 text-center">
                <div class="text-muted small">Terlambat</div>
                <div class="fw-bold fs-4 text-warning">{{ $lateCount }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Posisi</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Telat (mnt)</th><th>Lembur (mnt)</th></tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="fw-semibold">{{ $att->user->name }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($att->user->position) }}</span></td>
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
                            <td>{{ $att->late_minutes }}</td>
                            <td>{{ $att->overtime_minutes }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kehadiran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
