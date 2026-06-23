<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-arrow-left-right me-2"></i>Tukar Shift</h4>
        @if(Auth::user()->isKaryawan())
            <a href="{{ route('shift-swaps.create') }}" class="btn btn-danger btn-sm"><i class="bi bi-plus-circle me-1"></i>Ajukan Tukar Shift</a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Pemohon</th><th>Shift Pemohon</th><th>Target</th><th>Shift Target</th><th>Status</th><th>Tanggal</th></tr>
                </thead>
                <tbody>
                    @forelse($swaps as $swap)
                        <tr>
                            <td>{{ $swap->requester->name }}</td>
                            <td class="small">{{ $swap->requesterShift->date->format('d M') }} {{ $swap->requesterShift->start_time->format('H:i') }}-{{ $swap->requesterShift->end_time->format('H:i') }}</td>
                            <td>{{ $swap->target->name }}</td>
                            <td class="small">{{ $swap->targetShift->date->format('d M') }} {{ $swap->targetShift->start_time->format('H:i') }}-{{ $swap->targetShift->end_time->format('H:i') }}</td>
                            <td>
                                @switch($swap->status)
                                    @case('pending') <span class="badge bg-warning text-dark">Pending</span> @break
                                    @case('approved') <span class="badge bg-success">Disetujui</span> @break
                                    @case('rejected') <span class="badge bg-danger">Ditolak</span> @break
                                @endswitch
                            </td>
                            <td class="small text-muted">{{ $swap->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permintaan tukar shift.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $swaps->links() }}</div>
    </div>
</x-app-layout>
