<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-danger">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard HRD Pusat
            </h4>
            <p class="text-muted mb-0">Ringkasan operasional seluruh cabang OTI Fried Chicken — {{ $today->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-primary mb-2"><i class="bi bi-people-fill fs-2"></i></div>
                    <h3 class="fw-bold mb-0">{{ $totalKaryawan }}</h3>
                    <small class="text-muted">Total Karyawan Aktif</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-2"><i class="bi bi-building fs-2"></i></div>
                    <h3 class="fw-bold mb-0">{{ $totalCabang }}</h3>
                    <small class="text-muted">Cabang Aktif</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="bi bi-check-circle-fill fs-2"></i></div>
                    <h3 class="fw-bold mb-0">{{ $hadirHariIni }}</h3>
                    <small class="text-muted">Hadir Hari Ini</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-2"><i class="bi bi-clock-fill fs-2"></i></div>
                    <h3 class="fw-bold mb-0">{{ $terlambatHariIni }}</h3>
                    <small class="text-muted">Terlambat Hari Ini</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart me-2"></i>Progress Check-in Per Cabang</h6>
                </div>
                <div class="card-body">
                    @forelse($branchStats as $branch)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold small">{{ $branch->name }}</span>
                                <span class="badge {{ $branch->attendance_percentage >= 80 ? 'bg-success' : ($branch->attendance_percentage >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $branch->checked_in_today }}/{{ $branch->scheduled_today }} ({{ $branch->attendance_percentage }}%)
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar {{ $branch->attendance_percentage >= 80 ? 'bg-success' : ($branch->attendance_percentage >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                     style="width: {{ $branch->attendance_percentage }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">Belum ada data hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Persetujuan Pending</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cuti Pending</span>
                        <span class="badge bg-warning fs-6">{{ $pendingLeaves }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tukar Shift Pending</span>
                        <span class="badge bg-info fs-6">{{ $pendingSwaps }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
