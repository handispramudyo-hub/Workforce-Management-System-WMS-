<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-check2-square me-2"></i>Persetujuan Cuti</h4>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Karyawan</th><th>Cabang</th><th>Tipe</th><th>Tanggal</th><th>Hari</th><th>Alasan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr>
                            <td class="fw-semibold">{{ $leave->user->name }}</td>
                            <td><span class="badge bg-secondary">{{ $leave->branch->code ?? '-' }}</span></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $leave->type)) }}</td>
                            <td>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</td>
                            <td>{{ $leave->total_days }} hari</td>
                            <td class="small">{{ $leave->reason ?? '-' }}</td>
                            <td>
                                <form action="{{ route('leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success" onclick="return confirm('Setujui cuti ini?')"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}"><i class="bi bi-x-lg"></i></button>

                                <div class="modal fade" id="rejectModal{{ $leave->id }}">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header"><h5 class="modal-title">Tolak Cuti</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <p class="fw-semibold">{{ $leave->user->name }} - {{ $leave->total_days }} hari</p>
                                                    <label class="form-label">Alasan Penolakan</label>
                                                    <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Tolak Cuti</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pengajuan cuti pending.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
