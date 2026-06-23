@php
    $isKaryawan = Auth::user()->isKaryawan();
    $isHrd = method_exists(Auth::user(), 'isHrd') && Auth::user()->isHrd();
@endphp

@section('title', 'Cuti')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
<li class="breadcrumb-item active" aria-current="page">Cuti</li>
@endsection

@push('styles')
<style>
.oti-btn-success { background: var(--success); color: #fff; border: none; }
.oti-btn-success:hover { background: #388E3C; color: #fff; }
.oti-btn-danger { background: var(--danger); color: #fff; border: none; }
.oti-btn-danger:hover { background: #D32F2F; color: #fff; }
</style>
@endpush

<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold mb-0" style="color:var(--oti-red);">
            <i class="bi bi-file-earmark-text me-2"></i>Pengajuan Cuti
        </h4>
        <div class="d-flex gap-2 align-items-center">
            @if($isKaryawan)
                <a href="{{ route('leaves.create') }}" class="oti-btn oti-btn-primary d-flex align-items-center gap-1" style="padding:8px 20px; font-size:0.85rem;">
                    <i class="bi bi-plus-circle"></i> Ajukan Cuti
                </a>
            @endif
            @if(!$isKaryawan && isset($branches) && $branches->isNotEmpty())
                <form method="GET" action="{{ route('leaves.index') }}" class="d-flex align-items-center gap-2">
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
                        @if(!$isKaryawan)
                            <th>Karyawan</th>
                        @endif
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        @if(!$isKaryawan)
                            <th>Disetujui Oleh</th>
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr>
                            @if(!$isKaryawan)
                                <td>
                                    <div class="fw-semibold">{{ $leave->user->name }}</div>
                                    @if(isset($leave->branch))
                                        <div class="small text-muted">{{ $leave->branch->code ?? $leave->branch->name }}</div>
                                    @endif
                                </td>
                            @endif
                            <td>
                                <div>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</div>
                                <div class="small text-muted">{{ $leave->start_date->format('l') }}</div>
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $leave->type)) }}</td>
                            <td><span class="fw-semibold">{{ $leave->total_days }}</span> hari</td>
                            <td>
                                @switch($leave->status)
                                    @case('pending')
                                        <span class="oti-badge oti-badge-pending">Pending</span>
                                        @break
                                    @case('approved')
                                        <span class="oti-badge" style="background:#E8F5E9;color:#2E7D32;">Disetujui</span>
                                        @break
                                    @case('rejected')
                                        <span class="oti-badge" style="background:#FFEBEE;color:#C62828;">Ditolak</span>
                                        @break
                                @endswitch
                            </td>
                            @if(!$isKaryawan)
                                <td>{{ $leave->approver->name ?? '-' }}</td>
                                <td class="text-center">
                                    @if($leave->status === 'pending')
                                        <div class="d-flex gap-1 justify-content-center">
                                            <form action="{{ route('leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="oti-btn oti-btn-success" style="padding:6px 14px; font-size:0.78rem;" onclick="return confirm('Setujui cuti ini?')">
                                                    <i class="bi bi-check-lg me-1"></i>Setujui
                                                </button>
                                            </form>
                                            <button class="oti-btn oti-btn-danger" style="padding:6px 14px; font-size:0.78rem;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">
                                                <i class="bi bi-x-lg me-1"></i>Tolak
                                            </button>
                                        </div>

                                        <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content" style="border:none; border-radius:12px;">
                                                    <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header" style="border-bottom:1px solid #f0f0f0;">
                                                            <h5 class="modal-title fw-bold" style="font-family:'Poppins',sans-serif;">
                                                                <i class="bi bi-x-circle text-danger me-2"></i>Tolak Cuti
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="d-flex align-items-center gap-3 mb-3 p-3" style="background:#F8F9FA; border-radius:8px;">
                                                                <div class="avatar" style="width:40px;height:40px;border-radius:50%;background:var(--oti-red);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.9rem;">
                                                                    {{ strtoupper(substr($leave->user->name, 0, 1)) }}
                                                                </div>
                                                                <div>
                                                                    <div class="fw-semibold">{{ $leave->user->name }}</div>
                                                                    <div class="small text-muted">{{ $leave->total_days }} hari · {{ ucfirst(str_replace('_', ' ', $leave->type)) }}</div>
                                                                </div>
                                                            </div>
                                                            <label class="form-label fw-semibold">Alasan Penolakan</label>
                                                            <textarea name="rejection_reason" class="form-control" rows="4" placeholder="Masukkan alasan mengapa cuti ini ditolak..." required style="border-radius:8px;"></textarea>
                                                        </div>
                                                        <div class="modal-footer" style="border-top:1px solid #f0f0f0;">
                                                            <button type="button" class="oti-btn oti-btn-outline" style="padding:8px 20px; font-size:0.85rem;" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="oti-btn oti-btn-danger" style="padding:8px 20px; font-size:0.85rem;">
                                                                <i class="bi bi-x-lg me-1"></i>Tolak Cuti
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="small text-muted">-</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isKaryawan ? 5 : 7 }}" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-3 d-block mb-2" style="color:#ccc;"></i>
                                <span>Belum ada pengajuan cuti.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaves->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
