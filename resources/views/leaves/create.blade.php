<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h4 class="fw-bold text-danger mb-4"><i class="bi bi-plus-circle me-2"></i>Ajukan Cuti</h4>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('leaves.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipe Cuti</label>
                            <select name="type" class="form-select" required>
                                <option value="tahunan">Cuti Tahunan</option>
                                <option value="sakit">Cuti Sakit</option>
                                <option value="menikah">Cuti Menikah</option>
                                <option value="melahirkan">Cuti Melahirkan</option>
                                <option value="dinas_luar">Dinas Luar</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control" min="{{ today()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Selesai</label>
                                <input type="date" name="end_date" class="form-control" min="{{ today()->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alasan</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Berikan alasan pengajuan cuti..."></textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-danger">Ajukan Cuti</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
