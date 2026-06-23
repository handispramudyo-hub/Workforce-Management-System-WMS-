<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-file-earmark-text me-2"></i>Pengajuan Cuti</h4>
        <div class="d-flex gap-2 mt-2 mt-md-0">
            @if(Auth::user()->isKaryawan())
                <a href="{{ route('leaves.create') }}" class="btn btn-danger btn-sm"><i class="bi bi-plus-circle me-1"></i>Ajukan Cuti</a>
            @endif
            @if(Auth::user()->isHrd() && isset($branches))
                <select class="form-select form-select-sm" style="width:auto;" onchange="window.location.href='?branch_id='+this.value">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Cabang</th>
                        <th>Tipe</th>
                        <th>Hari</th>
                        <th>Status</th>
                        <th>Diajukan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $leave->user->name }}</td>
                            <td><span class="badge bg-secondary">{{ $leave->branch->code ?? '-' }}</span></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $leave->type)) }}</td>
                            <td>{{ $leave->total_days }} hari</td>
                            <td>
                                @switch($leave->status)
                                    @case('pending') <span class="badge bg-warning text-dark">Pending</span> @break
                                    @case('approved') <span class="badge bg-success">Disetujui</span> @break
                                    @case('rejected') <span class="badge bg-danger">Ditolak</span> @break
                                @endswitch
                            </td>
                            <td class="small text-muted">{{ $leave->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan cuti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $leaves->links() }}</div>
    </div>
</x-app-layout>
