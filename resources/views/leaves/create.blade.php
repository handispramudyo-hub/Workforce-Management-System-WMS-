@php
    $balance = Auth::user()->leave_balance ?? 0;
@endphp

@section('title', 'Ajukan Cuti')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
<li class="breadcrumb-item"><a href="{{ route('leaves.index') }}">Cuti</a></li>
<li class="breadcrumb-item active" aria-current="page">Ajukan</li>
@endsection

<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4" style="color:var(--oti-red);">
                <i class="bi bi-plus-circle me-2"></i>Ajukan Cuti
            </h4>

            <div class="oti-card p-3 mb-4 d-flex align-items-center gap-3" style="background:#FFF8E1; border-left:4px solid var(--oti-yellow);">
                <div style="width:44px;height:44px;border-radius:10px;background:var(--oti-yellow);display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:#fff;flex-shrink:0;">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <div class="small text-muted">Sisa Cuti Tahunan</div>
                    <div class="fw-bold" style="font-size:1.3rem; font-family:'Poppins',sans-serif; color:var(--oti-dark);">{{ $balance }} <span style="font-size:0.85rem; font-weight:400; color:#6c757d;">hari</span></div>
                </div>
            </div>

            <div class="oti-card">
                <div class="card-body">
                    <form action="{{ route('leaves.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-tag me-1" style="color:var(--oti-red);"></i>Jenis Cuti
                            </label>
                            <select name="type" class="form-select" required style="border-radius:8px; padding:10px 14px;">
                                <option value="" disabled selected>— Pilih Jenis Cuti —</option>
                                <option value="tahunan">Cuti Tahunan</option>
                                <option value="sakit">Cuti Sakit</option>
                                <option value="menikah">Cuti Menikah</option>
                                <option value="melahirkan">Cuti Melahirkan</option>
                                <option value="dinas_luar">Dinas Luar</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-1" style="color:var(--oti-red);"></i>Tanggal Mulai
                                </label>
                                <input type="date" name="start_date" class="form-control" min="{{ today()->format('Y-m-d') }}" required style="border-radius:8px; padding:10px 14px;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-1" style="color:var(--oti-red);"></i>Tanggal Selesai
                                </label>
                                <input type="date" name="end_date" class="form-control" min="{{ today()->format('Y-m-d') }}" required style="border-radius:8px; padding:10px 14px;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-chat-dots me-1" style="color:var(--oti-red);"></i>Alasan
                            </label>
                            <textarea name="reason" class="form-control" rows="4" placeholder="Berikan alasan pengajuan cuti Anda..." style="border-radius:8px; padding:10px 14px;"></textarea>
                        </div>

                        <hr style="opacity:0.5;">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('leaves.index') }}" class="oti-btn oti-btn-outline d-flex align-items-center gap-1" style="padding:10px 24px;">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                            <button type="submit" class="oti-btn oti-btn-primary d-flex align-items-center gap-1" style="padding:10px 28px;">
                                <i class="bi bi-send"></i> Ajukan Cuti
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
