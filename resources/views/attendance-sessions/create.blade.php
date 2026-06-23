@section('title', 'Buat Sesi Absensi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('attendance-sessions.index') }}">Sesi Absensi</a></li>
    <li class="breadcrumb-item active">Buat Baru</li>
@endsection

<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="oti-card">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-3 p-2" style="background: rgba(229,57,53,0.1);">
                        <i class="bi bi-plus-circle fs-4" style="color: #E53935;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif;">Buat Sesi Absensi Baru</h5>
                        <small class="text-muted">Atur jadwal buka dan tutup absensi</small>
                    </div>
                </div>

                <form method="POST" action="{{ route('attendance-sessions.store') }}">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small mb-1">Cabang <small class="text-muted">(opsional)</small></label>
                            <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">Semua Cabang (Global)</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <small class="text-muted">Kosongkan jika berlaku untuk semua cabang</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small mb-1">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="date" value="{{ old('date', request('date', date('Y-m-d'))) }}"
                                   class="form-control @error('date') is-invalid @enderror">
                            @error('date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: rgba(25,135,84,0.05); border:1px solid rgba(25,135,84,0.15);">
                                <h6 class="fw-bold mb-3" style="color:#198754;">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Check-In
                                </h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Mulai <span class="text-danger">*</span></label>
                                        <input type="time" name="check_in_start" value="{{ old('check_in_start', '06:00') }}"
                                               class="form-control @error('check_in_start') is-invalid @enderror">
                                        @error('check_in_start') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Sampai <span class="text-danger">*</span></label>
                                        <input type="time" name="check_in_end" value="{{ old('check_in_end', '09:00') }}"
                                               class="form-control @error('check_in_end') is-invalid @enderror">
                                        @error('check_in_end') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background: rgba(13,202,240,0.05); border:1px solid rgba(13,202,240,0.15);">
                                <h6 class="fw-bold mb-3" style="color:#0dcaf0;">
                                    <i class="bi bi-box-arrow-right me-1"></i>Check-Out
                                </h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Mulai <span class="text-danger">*</span></label>
                                        <input type="time" name="check_out_start" value="{{ old('check_out_start', '16:00') }}"
                                               class="form-control @error('check_out_start') is-invalid @enderror">
                                        @error('check_out_start') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Sampai <span class="text-danger">*</span></label>
                                        <input type="time" name="check_out_end" value="{{ old('check_out_end', '18:00') }}"
                                               class="form-control @error('check_out_end') is-invalid @enderror">
                                        @error('check_out_end') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small mb-1">Catatan</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                                  rows="2" placeholder="Opsional, misal: sesi khusus lembur">{{ old('notes') }}</textarea>
                        @error('notes') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="form-check-input" role="switch" checked
                                   style="width:44px; height:22px; cursor:pointer;">
                            <label for="is_active" class="form-check-label fw-semibold" style="cursor:pointer;">
                                Aktifkan sesi segera setelah dibuat
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn oti-btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Sesi Absensi
                        </button>
                        <a href="{{ route('attendance-sessions.index') }}" class="btn oti-btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
