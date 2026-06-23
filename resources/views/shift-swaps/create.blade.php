<x-app-layout>
@section('title', 'Ajukan Tukar Shift')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('shift-swaps.index') }}">Tukar Shift</a></li>
    <li class="breadcrumb-item active" aria-current="page">Ajukan</li>
@endsection

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h4 class="fw-heading fw-bold mb-4"><i class="bi bi-arrow-left-right me-2" style="color:var(--oti-red);"></i>Ajukan Tukar Shift</h4>

        {{-- Steps Indicator --}}
        <div class="oti-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-1" style="width:40px;height:40px;background:var(--oti-red);">1</div>
                    <div class="small fw-semibold">Shift Saya</div>
                </div>
                <div class="flex-grow-1 mx-2" style="height:2px;background:var(--oti-red);"></div>
                <div class="text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-1" style="width:40px;height:40px;background:var(--oti-red);">2</div>
                    <div class="small fw-semibold">Karyawan Target</div>
                </div>
                <div class="flex-grow-1 mx-2" style="height:2px;background:#dee2e6;"></div>
                <div class="text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white mb-1" style="width:40px;height:40px;background:#adb5bd;">3</div>
                    <div class="small fw-semibold text-muted">Shift Target</div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="oti-card p-4">
            <form action="{{ route('shift-swaps.store') }}" method="POST">
                @csrf

                {{-- Step 1 --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold d-flex align-items-center gap-2">
                        <span class="badge rounded-pill" style="background:var(--oti-red);">1</span>
                        Pilih Shift Saya
                    </label>
                    <select name="requester_shift_id" class="form-select" required>
                        <option value="">-- Pilih Shift --</option>
                        @foreach($myShifts as $shift)
                            <option value="{{ $shift->id }}" data-shift-type="{{ $shift->shift_type }}">{{ $shift->date->format('d M Y') }} ({{ $shift->start_time->format('H:i') }}-{{ $shift->end_time->format('H:i') }}) — {{ $shift->shift_label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Step 2 --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold d-flex align-items-center gap-2">
                        <span class="badge rounded-pill" style="background:var(--oti-red);">2</span>
                        Pilih Karyawan Target
                    </label>
                    <select name="target_id" class="form-select" required id="targetSelect">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($colleagues as $col)
                            <option value="{{ $col->id }}">{{ $col->name }} ({{ ucfirst($col->position) }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Step 3 --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold d-flex align-items-center gap-2">
                        <span class="badge rounded-pill" style="background:#adb5bd;">3</span>
                        Pilih Shift Target
                    </label>
                    <select name="target_shift_id" class="form-select" required id="targetShiftSelect" disabled>
                        <option value="">-- Pilih dulu karyawan target --</option>
                    </select>
                </div>

                {{-- Alasan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Alasan</label>
                    <textarea name="reason" class="form-control" rows="3" placeholder="Jelaskan alasan Anda ingin tukar shift..."></textarea>
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('shift-swaps.index') }}" class="oti-btn-outline btn">
                        <i class="bi bi-arrow-left me-1"></i>Batal
                    </a>
                    <button type="submit" class="oti-btn-primary btn">
                        <i class="bi bi-send me-1"></i>Kirim Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var targetSelect = document.getElementById('targetSelect');
    var targetShiftSelect = document.getElementById('targetShiftSelect');

    targetSelect.addEventListener('change', function() {
        var targetId = this.value;

        if (targetId) {
            targetShiftSelect.disabled = true;
            targetShiftSelect.innerHTML = '<option value="">Loading...</option>';

            fetch('/api/employees/' + targetId + '/shifts')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    targetShiftSelect.innerHTML = '<option value="">-- Pilih Shift Target --</option>';
                    var labels = {pagi: 'Pagi', siang: 'Siang', regular: 'Regular'};
                    data.forEach(function(s) {
                        var label = labels[s.shift_type] || 'Regular';
                        targetShiftSelect.innerHTML += '<option value="' + s.id + '" data-shift-type="' + s.shift_type + '">' + s.date + ' (' + s.start_time + '-' + s.end_time + ') — ' + label + '</option>';
                    });
                    targetShiftSelect.disabled = false;
                })
                .catch(function() {
                    targetShiftSelect.innerHTML = '<option value="">Gagal memuat data</option>';
                    targetShiftSelect.disabled = false;
                });
        } else {
            targetShiftSelect.innerHTML = '<option value="">-- Pilih dulu karyawan target --</option>';
            targetShiftSelect.disabled = true;
        }
    });
});
</script>
@endpush
</x-app-layout>
