@section('title', 'Atur Sesi Absensi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Sesi Absensi</li>
@endsection

<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-2" style="background: rgba(229,57,53,0.1);">
                        <i class="bi bi-clock-history fs-3" style="color: #E53935;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="font-family: 'Poppins', sans-serif; color: #212121;">
                            Atur Sesi Absensi
                        </h4>
                        <p class="text-muted mb-0" style="font-family: 'Inter', sans-serif;">
                            <i class="bi bi-gear me-1"></i>Kelola buka/tutup sesi absensi per cabang
                        </p>
                    </div>
                </div>
                <a href="{{ route('attendance-sessions.create') }}" class="btn oti-btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Buat Sesi Baru
                </a>
            </div>
        </div>
    </div>

    <div class="oti-card mb-4">
        <form method="GET" action="{{ route('attendance-sessions.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Cabang</label>
                <select name="branch_id" class="form-select">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn oti-btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <div class="oti-card">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="oti-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Cabang</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td class="fw-semibold">{{ $session->date->translatedFormat('d M Y') }}</td>
                            <td>{{ $session->branch?->name ?? 'Semua Cabang' }}</td>
                            <td>
                                <span class="small text-muted">Buka</span>
                                <span class="fw-semibold">{{ substr($session->check_in_start, 0, 5) }}</span>
                                <span class="text-muted mx-1">-</span>
                                <span class="fw-semibold">{{ substr($session->check_in_end, 0, 5) }}</span>
                            </td>
                            <td>
                                <span class="small text-muted">Buka</span>
                                <span class="fw-semibold">{{ substr($session->check_out_start, 0, 5) }}</span>
                                <span class="text-muted mx-1">-</span>
                                <span class="fw-semibold">{{ substr($session->check_out_end, 0, 5) }}</span>
                            </td>
                            <td>
                                @if($session->is_active)
                                    <span class="oti-badge-hadir">Aktif</span>
                                @else
                                    <span class="oti-badge-alpha">Tutup</span>
                                @endif
                            </td>
                            <td>
                                <span class="small text-muted" style="max-width:150px; display:inline-block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $session->notes ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('attendance-sessions.toggle', $session) }}" method="POST"
                                          onsubmit="return confirm('{{ $session->is_active ? 'Tutup' : 'Buka' }} sesi absensi ini?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $session->is_active ? 'btn-warning' : 'btn-success' }}">
                                            <i class="bi {{ $session->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                            {{ $session->is_active ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('attendance-sessions.edit', $session) }}" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('attendance-sessions.destroy', $session) }}" method="POST"
                                          onsubmit="return confirm('Hapus sesi absensi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="text-center py-5">
                                    <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">Belum ada sesi absensi untuk tanggal ini.</p>
                                    <a href="{{ route('attendance-sessions.create') }}" class="btn oti-btn-primary mt-3">
                                        <i class="bi bi-plus-lg me-1"></i>Buat Sesi Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
