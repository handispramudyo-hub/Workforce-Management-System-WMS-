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
                            <div class="small text-muted">{{ $leave->branch?->name ?? '-' }}</div>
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
