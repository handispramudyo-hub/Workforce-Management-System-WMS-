@section('title', 'Persetujuan Cuti')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
<li class="breadcrumb-item active" aria-current="page">Persetujuan Cuti</li>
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
            <i class="bi bi-check2-square me-2"></i>Persetujuan Cuti
        </h4>
        <span class="oti-badge oti-badge-pending d-flex align-items-center gap-1">
            <i class="bi bi-clock"></i> {{ $leaves->count() }} pengajuan pending
        </span>
    </div>

    <div class="oti-card">
        @if($leaves->isNotEmpty())
            <div class="table-responsive">
                <table class="oti-table">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Cabang</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Durasi</th>
                            <th>Alasan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $leave)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar" style="width:34px;height:34px;border-radius:50%;background:var(--oti-red);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:0.75rem;flex-shrink:0;">
                                            {{ strtoupper(substr($leave->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $leave->user->name }}</div>
                                            <div class="small text-muted">Diajukan {{ $leave->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="oti-badge" style="background:#E3F2FD;color:#1565C0;">
                                        <i class="bi bi-building me-1"></i>{{ $leave->branch->name ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</div>
                                    <div class="small text-muted">{{ $leave->start_date->format('l') }}</div>
                                </td>
                                <td>{{ ucfirst(str_replace('_', ' ', $leave->type)) }}</td>
                                <td><span class="fw-semibold">{{ $leave->total_days }}</span> hari</td>
                                <td style="max-width:200px;">
                                    <span class="small" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        {{ $leave->reason ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <form action="{{ route('leaves.approve', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="oti-btn oti-btn-success d-flex align-items-center gap-1" style="padding:6px 14px; font-size:0.78rem;" onclick="return confirm('Setujui cuti {{ $leave->user->name }}?')">
                                                <i class="bi bi-check-lg"></i> Setujui
                                            </button>
                                        </form>
                                        <button class="oti-btn oti-btn-danger d-flex align-items-center gap-1" style="padding:6px 14px; font-size:0.78rem;" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </div>

                                    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content" style="border:none; border-radius:12px;">
                                                <form action="{{ route('leaves.reject', $leave->id) }}" method="POST">
                                                    @csrf @method('PATCH')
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
                                                            <div class="text-start">
                                                                <div class="fw-semibold">{{ $leave->user->name }}</div>
                                                                <div class="small text-muted">{{ $leave->total_days }} hari · {{ ucfirst(str_replace('_', ' ', $leave->type)) }}</div>
                                                                <div class="small text-muted">{{ $leave->branch->name ?? '-' }}</div>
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
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div style="width:80px;height:80px;border-radius:50%;background:#FFF3E0;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="bi bi-inbox" style="font-size:2rem;color:#FF9800;"></i>
                </div>
                <h5 class="fw-bold text-muted mb-1">Tidak ada pengajuan pending</h5>
                <p class="small text-muted mb-0">Semua pengajuan cuti sudah diproses.</p>
            </div>
        @endif
    </div>
</x-app-layout>
