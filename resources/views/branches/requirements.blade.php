<x-app-layout>
    @section('title', 'Kebutuhan Shift')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">Data Cabang</a></li>
        <li class="breadcrumb-item active">Kebutuhan Shift</li>
    @endsection

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-sliders me-2" style="color:var(--oti-red);"></i>Kebutuhan Shift — {{ $branch->name }}</h4>
            <p class="text-muted mb-0">{{ $branch->address ?? '-' }}</p>
        </div>
    </div>

    <div class="oti-card">
        <div class="card-body">
            <form action="{{ route('branches.requirements.update', $branch) }}" method="POST">
                @csrf @method('PUT')
                <div class="table-responsive">
                    <table class="oti-table">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Nama Shift</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Min Kasir</th>
                                <th>Min Dapur</th>
                                <th>Min Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $dayTypes = ['weekday' => 'Weekday', 'weekend' => 'Weekend', 'holiday' => 'Hari Libur'];
                                $shifts = ['Pagi', 'Siang', 'Malam'];
                                $defaults = [
                                    'Pagi' => ['start' => '08:00', 'end' => '15:00'],
                                    'Siang' => ['start' => '14:00', 'end' => '21:00'],
                                    'Malam' => ['start' => '21:00', 'end' => '05:00'],
                                ];
                            @endphp
                            @foreach($dayTypes as $key => $label)
                                @foreach($shifts as $shiftName)
                                    @php
                                        $req = $requirements->firstWhere(fn($r) => $r->day_type === $key && $r->shift_name === $shiftName);
                                        $start = $req ? substr($req->start_time, 0, 5) : $defaults[$shiftName]['start'];
                                        $end = $req ? substr($req->end_time, 0, 5) : $defaults[$shiftName]['end'];
                                        $minKasir = $req ? $req->min_kasir : 1;
                                        $minDapur = $req ? $req->min_dapur : 1;
                                        $minTotal = $req ? $req->min_total : 2;
                                    @endphp
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $label }}</span></td>
                                        <td class="fw-semibold">{{ $shiftName }}</td>
                                        <td><input type="time" name="requirements[{{ $key }}_{{ $shiftName }}][start_time]" value="{{ $start }}" class="form-control form-control-sm" style="max-width:140px;"></td>
                                        <td><input type="time" name="requirements[{{ $key }}_{{ $shiftName }}][end_time]" value="{{ $end }}" class="form-control form-control-sm" style="max-width:140px;"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_kasir]" value="{{ $minKasir }}" class="form-control form-control-sm" min="0" style="max-width:80px;"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_dapur]" value="{{ $minDapur }}" class="form-control form-control-sm" min="0" style="max-width:80px;"></td>
                                        <td><input type="number" name="requirements[{{ $key }}_{{ $shiftName }}][min_total]" value="{{ $minTotal }}" class="form-control form-control-sm" min="1" style="max-width:80px;"></td>
                                        <input type="hidden" name="requirements[{{ $key }}_{{ $shiftName }}][day_type]" value="{{ $key }}">
                                        <input type="hidden" name="requirements[{{ $key }}_{{ $shiftName }}][shift_name]" value="{{ $shiftName }}">
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="oti-btn oti-btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
