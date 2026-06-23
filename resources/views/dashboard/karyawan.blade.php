<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-danger">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Saya
            </h4>
            <p class="text-muted mb-0">Halo, {{ $user->name }} — {{ $today->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm {{ $todayShift ? 'border-start border-4 border-danger' : '' }}">
                <div class="card-body">
                    @if($todayShift)
                        <div class="row align-items-center">
                            <div class="col-md-5 mb-3 mb-md-0">
                                <small class="text-muted d-block">Shift Hari Ini</small>
                                <h5 class="fw-bold mb-1">
                                    {{ $todayShift->start_time->format('H:i') }} — {{ $todayShift->end_time->format('H:i') }}
                                </h5>
                                <span class="badge bg-secondary">{{ ucfirst($todayShift->shift_type) }}</span>
                                <span class="text-muted small ms-2">{{ $user->branch->name }}</span>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0 text-center">
                                @if(!$user->hasCheckedInToday())
                                    <div id="checkInSection">
                                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i>Pastikan GPS aktif</p>
                                        <button type="button" class="btn btn-success btn-lg w-100" id="btnCheckIn" onclick="doCheckIn()">
                                            <i class="bi bi-geo-alt-fill me-2"></i>CHECK-IN
                                        </button>
                                        <div id="locationStatus" class="mt-1 small text-muted"></div>
                                    </div>
                                @elseif(!$user->hasCheckedOutToday())
                                    <button type="button" class="btn btn-danger btn-lg w-100" id="btnCheckOut" onclick="doCheckOut()">
                                        <i class="bi bi-box-arrow-right me-2"></i>CHECK-OUT
                                    </button>
                                @else
                                    <div class="text-success py-3">
                                        <i class="bi bi-check-circle-fill fs-1 d-block mb-1"></i>
                                        <span class="fw-bold">Sudah Selesai</span>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                @if($todayAttendance && $todayAttendance->check_in)
                                    <small class="text-muted d-block">Check-in</small>
                                    <span class="fw-bold text-success">{{ $todayAttendance->check_in->format('H:i:s') }}</span>
                                    @if($todayAttendance->late_minutes > 0)
                                        <br><span class="badge bg-warning text-dark mt-1">Terlambat {{ $todayAttendance->late_minutes }} menit</span>
                                    @endif
                                @else
                                    <small class="text-muted">Belum check-in</small>
                                @endif
                                @if($todayAttendance && $todayAttendance->check_out)
                                    <br><small class="text-muted d-block mt-2">Check-out</small>
                                    <span class="fw-bold text-danger">{{ $todayAttendance->check_out->format('H:i:s') }}</span>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-calendar-x text-muted fs-1"></i>
                            <p class="text-muted mt-2 mb-0">Tidak ada jadwal shift hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="bi bi-calendar-check fs-1"></i></div>
                    <h5 class="fw-bold">{{ $sisaCuti }} Hari</h5>
                    <small class="text-muted">Sisa Saldo Cuti</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-{{ $skorKinerja >= 80 ? 'success' : ($skorKinerja >= 60 ? 'warning' : 'danger') }} mb-2">
                        <i class="bi bi-trophy fs-1"></i>
                    </div>
                    <h5 class="fw-bold">{{ $skorKinerja }}</h5>
                    <small class="text-muted">Skor Kinerja</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-secondary mb-2"><i class="bi bi-file-text fs-1"></i></div>
                    <h5 class="fw-bold">{{ $pendingLeaves }}</h5>
                    <small class="text-muted">Cuti Pending</small>
                </div>
            </div>
        </div>
    </div>

    @if($nextWeekShifts->count() > 0)
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-week me-2"></i>Jadwal Minggu Depan</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Tanggal</th><th>Jam</th><th>Tipe</th></tr>
                        </thead>
                        <tbody>
                            @foreach($nextWeekShifts as $shift)
                                <tr>
                                    <td>{{ $shift->date->translatedFormat('l, d M') }}</td>
                                    <td>{{ $shift->start_time->format('H:i') }} - {{ $shift->end_time->format('H:i') }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($shift->shift_type) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <form id="checkInForm" method="POST" action="{{ route('attendance.checkin') }}" style="display:none;">
        @csrf
        <input type="hidden" name="latitude" id="checkInLat">
        <input type="hidden" name="longitude" id="checkInLng">
    </form>
    <form id="checkOutForm" method="POST" action="{{ route('attendance.checkout') }}" style="display:none;">
        @csrf
        <input type="hidden" name="latitude" id="checkOutLat">
        <input type="hidden" name="longitude" id="checkOutLng">
    </form>

    <script>
    function doCheckIn() {
        var btn = document.getElementById('btnCheckIn');
        var status = document.getElementById('locationStatus');
        btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';

        if (!navigator.geolocation) {
            document.getElementById('checkInForm').submit();
            return;
        }

        navigator.geolocation.getCurrentPosition(function(pos) {
            document.getElementById('checkInLat').value = pos.coords.latitude;
            document.getElementById('checkInLng').value = pos.coords.longitude;
            status.textContent = 'Lokasi terdeteksi. Memproses...';
            document.getElementById('checkInForm').submit();
        }, function() {
            status.textContent = 'Gagal dapat lokasi. Check-in tanpa GPS.';
            document.getElementById('checkInForm').submit();
        }, { enableHighAccuracy: true, timeout: 10000 });
    }

    function doCheckOut() {
        var btn = document.getElementById('btnCheckOut');
        btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';

        if (!navigator.geolocation) {
            document.getElementById('checkOutForm').submit();
            return;
        }

        navigator.geolocation.getCurrentPosition(function(pos) {
            document.getElementById('checkOutLat').value = pos.coords.latitude;
            document.getElementById('checkOutLng').value = pos.coords.longitude;
            document.getElementById('checkOutForm').submit();
        }, function() {
            document.getElementById('checkOutForm').submit();
        }, { enableHighAccuracy: true, timeout: 10000 });
    }
    </script>
</x-app-layout>
