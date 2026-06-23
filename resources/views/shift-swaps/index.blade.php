<x-app-layout>
@section('title', 'Tukar Shift')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tukar Shift</li>
@endsection

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-heading fw-bold mb-0"><i class="bi bi-arrow-left-right me-2" style="color:var(--oti-red);"></i>Tukar Shift</h4>
    <div class="d-flex gap-2 align-items-center">
        @if(Auth::user()->isKaryawan())
            <a href="{{ route('shift-swaps.create') }}" class="oti-btn-primary btn">
                <i class="bi bi-plus-circle me-1"></i>Ajukan Tukar Shift
            </a>
        @endif
        @if(isset($branches) && $branches->isNotEmpty())
            <form method="GET" action="{{ route('shift-swaps.index') }}" class="d-inline">
                <select name="branch_id" class="form-select form-select-sm" style="width:auto; border-radius:8px; min-width:170px;" onchange="this.form.submit()">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
</div>

<div class="oti-card">
    <div class="table-responsive">
        <table class="oti-table">
            <thead>
                <tr>
                    <th>Pemohon</th>
                    <th>Shift Saya</th>
                    <th>Target</th>
                    <th>Shift Target</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($swaps as $swap)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $swap->requester->name }}</div>
                            <small class="text-muted">{{ ucfirst($swap->requester->position ?? 'Karyawan') }}</small>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="fw-semibold" style="font-size:0.85rem;">
                                    {!! $swap->requesterShift->shift_badge !!}
                                </span>
                                <span class="text-muted small">
                                    {{ $swap->requesterShift->date->format('d M') }}
                                    {{ $swap->requesterShift->start_time->format('H:i') }}-{{ $swap->requesterShift->end_time->format('H:i') }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $swap->target->name }}</div>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="fw-semibold" style="font-size:0.85rem;">
                                    {!! $swap->targetShift->shift_badge !!}
                                </span>
                                <span class="text-muted small">
                                    {{ $swap->targetShift->date->format('d M') }}
                                    {{ $swap->targetShift->start_time->format('H:i') }}-{{ $swap->targetShift->end_time->format('H:i') }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted small">{{ Str::limit($swap->reason, 30) }}</span>
                        </td>
                        <td>
                            @switch($swap->status)
                                @case('pending')
                                    <span class="oti-badge oti-badge-pending">Pending</span>
                                    @break
                                @case('approved')
                                    <span class="oti-badge oti-badge-hadir">Disetujui</span>
                                    @break
                                @case('rejected')
                                    <span class="oti-badge oti-badge-alpha">Ditolak</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            @if($swap->status === 'pending' && Auth::user()->hasRole(['hrd', 'kepala_cabang']))
                                <div class="d-flex gap-1">
                                    <form action="{{ route('shift-swaps.approve', $swap) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="oti-btn-success btn btn-sm" title="Setujui">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('shift-swaps.reject', $swap) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="oti-btn-danger btn btn-sm" title="Tolak">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <small class="text-muted">{{ $swap->created_at->diffForHumans() }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada permintaan tukar shift.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-center">
        {{ $swaps->links() }}
    </div>
</div>
</x-app-layout>
