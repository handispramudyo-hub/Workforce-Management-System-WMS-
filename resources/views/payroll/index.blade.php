<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-cash-stack me-2"></i>Laporan Payroll</h4>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            @if(isset($branches) && $branches->count() > 0)
                <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id='+this.value+'&month={{ $month }}&year={{ $year }}'">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            @endif
            <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id={{ $branchId }}&month='+this.value+'&year={{ $year }}'">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endfor
            </select>
            <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id={{ $branchId }}&month={{ $month }}&year='+this.value">
                @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <a href="{{ route('payroll.export', ['branch_id' => $branchId, 'month' => $month, 'year' => $year]) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th><th>ID</th><th>Cabang</th><th>Posisi</th>
                        <th>Jadwal</th><th>Hadir</th><th>Telat</th><th>Alpha</th><th>Cuti</th>
                        <th>Telat (mnt)</th><th>Lembur (mnt)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrollData as $data)
                        <tr>
                            <td class="fw-semibold">{{ $data->employee->name }}</td>
                            <td class="small">{{ $data->employee->employee_id }}</td>
                            <td><span class="badge bg-secondary">{{ $data->employee->branch->code ?? '-' }}</span></td>
                            <td>{{ ucfirst($data->employee->position) }}</td>
                            <td>{{ $data->scheduled_days }}</td>
                            <td class="text-success fw-bold">{{ $data->hadir }}</td>
                            <td class="text-warning fw-bold">{{ $data->terlambat }}</td>
                            <td class="text-danger fw-bold">{{ $data->alpha }}</td>
                            <td>{{ $data->cuti }}</td>
                            <td>{{ $data->total_late_minutes }}</td>
                            <td>{{ $data->total_overtime_minutes }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="text-center text-muted py-4">Tidak ada data payroll.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
