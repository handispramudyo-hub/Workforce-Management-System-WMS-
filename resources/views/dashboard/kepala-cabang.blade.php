<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-danger">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Kepala Cabang
            </h4>
            <p class="text-muted mb-0">{{ $branch->name }} — {{ $today->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-primary mb-1"><i class="bi bi-people-fill fs-2"></i></div>
                    <h4 class="fw-bold mb-0">{{ $totalKaryawan }}</h4>
                    <small class="text-muted">Karyawan</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-1"><i class="bi bi-check2-circle fs-2"></i></div>
                    <h4 class="fw-bold mb-0">{{ $checkedInToday }}</h4>
                    <small class="text-muted">Sudah Absen</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-1"><i class="bi bi-exclamation-triangle-fill fs-2"></i></div>
                    <h4 class="fw-bold mb-0">{{ $notCheckedIn }}</h4>
                    <small class="text-muted">Belum Absen</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-danger mb-1"><i class="bi bi-clock-history fs-2"></i></div>
                    <h4 class="fw-bold mb-0">{{ $lateToday }}</h4>
                    <small class="text-muted">Terlambat</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-exclamation-circle text-danger me-2"></i>Karyawan Belum Check-in
                        @if($notCheckedIn > 0)
                            <span class="badge bg-danger ms-2">{{ $notCheckedIn }} orang</span>
                        @endif
                    </h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($absentEmployees as $emp)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold">{{ $emp->name }}</span>
                                    <br><small class="text-muted">{{ ucfirst($emp->position) }}</small>
                                </div>
                                <span class="badge bg-warning text-dark">Belum Check-in</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                <i class="bi bi-check-all fs-2 d-block text-success"></i>
                                Semua karyawan sudah check-in!
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bell me-2"></i>Notifikasi</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 p-2 bg-warning bg-opacity-10 rounded">
                        <span>Cuti Pending</span>
                        <span class="badge bg-warning fs-6">{{ $pendingLeaves }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 p-2 bg-info bg-opacity-10 rounded">
                        <span>Tukar Shift Pending</span>
                        <span class="badge bg-info fs-6">{{ $pendingSwaps }}</span>
                    </div>
                    <div class="d-flex justify-content-between p-2 bg-danger bg-opacity-10 rounded">
                        <span>Keterlambatan Bulan Ini</span>
                        <span class="badge bg-danger fs-6">{{ $monthlyLate }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
