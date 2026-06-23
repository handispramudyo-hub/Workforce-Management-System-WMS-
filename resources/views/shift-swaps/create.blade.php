<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold text-danger mb-4"><i class="bi bi-arrow-left-right me-2"></i>Tukar Shift</h4>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('shift-swaps.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Shift Saya</label>
                                <select name="requester_shift_id" class="form-select" required>
                                    <option value="">-- Pilih Shift --</option>
                                    @foreach($myShifts as $shift)
                                        <option value="{{ $shift->id }}">{{ $shift->date->format('d M Y') }} ({{ $shift->start_time->format('H:i') }}-{{ $shift->end_time->format('H:i') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Karyawan Target</label>
                                <select name="target_id" class="form-select" required id="targetSelect">
                                    <option value="">-- Pilih Karyawan --</option>
                                    @foreach($colleagues as $col)
                                        <option value="{{ $col->id }}">{{ $col->name }} ({{ ucfirst($col->position) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shift Target</label>
                            <select name="target_shift_id" class="form-select" required id="targetShiftSelect">
                                <option value="">-- Pilih dulu karyawan target --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alasan</label>
                            <textarea name="reason" class="form-control" rows="2" placeholder="Alasan tukar shift..."></textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('shift-swaps.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-danger">Kirim Permintaan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('targetSelect').addEventListener('change', function() {
        var targetId = this.value;
        var select = document.getElementById('targetShiftSelect');
        select.innerHTML = '<option value="">Loading...</option>';

        if (targetId) {
            fetch('/api/employees/' + targetId + '/shifts')
                .then(r => r.json())
                .then(data => {
                    select.innerHTML = '<option value="">-- Pilih Shift Target --</option>';
                    data.forEach(function(s) {
                        select.innerHTML += '<option value="' + s.id + '">' + s.date + ' (' + s.start_time + '-' + s.end_time + ')</option>';
                    });
                })
                .catch(function() {
                    select.innerHTML = '<option value="">Gagal memuat data</option>';
                });
        } else {
            select.innerHTML = '<option value="">-- Pilih dulu karyawan target --</option>';
        }
    });
    </script>
</x-app-layout>
