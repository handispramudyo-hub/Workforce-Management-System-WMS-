<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-danger mb-1"><i class="bi bi-sliders me-2"></i>Kebutuhan Shift</h4>
            <p class="text-muted mb-0">{{ $branch->name }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('branches.requirements.update', $branch) }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Tipe Hari</th><th>Shift</th><th>Jam Mulai</th><th>Jam Selesai</th>
                                <th>Min Kasir</th><th>Min Dapur</th><th>Min Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $dayTypes = ['weekday' => 'Weekday', 'weekend' => 'Weekend', 'holiday' => 'Hari Libur'];
                            @endphp
                            @foreach($dayTypes as $key => $label)
                                @foreach(['Pagi', 'Siang'] as $shiftName)
                                    @php
                                        $req = $requirements->firstWhere(fn($r) => $r->day_type === $key && $r->shift_name === $shiftName);
                                        $start = $req ? substr($req->start_time, 0, 5) : ($shiftName === 'Pagi' ? '08:00' : '14:00');
                                        $end = $req ? substr($req->end_time, 0, 5) : ($shiftName === 'Pagi' ? '15:00' : '21:00');
                                        $minKasir = $req ? $req->min_kasir : 2;
                                        $minDapur = $req ? $req->min_dapur : 2;
                                        $minTotal = $req ? $req->min_total : 4;
                                    @endphp
                                    <tr>
                                        <td>{{ $label }}</td>
                                        <td>{{ $shiftName }}</td>
                                        <td><input type="time" name="requirements[{{ $key }}_{{ $shiftName }}][start_time]" value="{{ $start }}" class="form-control form-control-sm"></td>
                                        <td><input type="time" name="requirements[{{ $key }}_{{ $shiftName }}][end_time]" value="{{ $end }}" class="form-control form-control-sm"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_kasir]" value="{{ $minKasir }}" class="form-control form-control-sm" min="0"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_dapur]" value="{{ $minDapur }}" class="form-control form-control-sm" min="0"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_total]" value="{{ $minTotal }}" class="form-control form-control-sm" min="1"></td>
                                        <input type="hidden" name="requirements[{{ $key }}_{{ $shiftName }}][day_type]" value="{{ $key }}">
                                        <input type="hidden" name="requirements[{{ $key }}_{{ $shiftName }}][shift_name]" value="{{ $shiftName }}">
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-danger">Simpan Kebutuhan Shift</button>
            </form>
        </div>
    </div>
</x-app-layout>
