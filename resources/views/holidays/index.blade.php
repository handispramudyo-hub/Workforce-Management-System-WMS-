<x-app-layout>
    @section('title', 'Hari Libur Nasional')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Hari Libur Nasional</li>
    @endsection

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-calendar-heart me-2" style="color:var(--oti-red);"></i>Hari Libur Nasional</h4>
    </div>

    <div class="oti-card mb-4">
        <div class="card-body">
            <h6 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-1" style="color:var(--oti-red);"></i>Tambah Hari Libur</h6>
            <form action="{{ route('holidays.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Libur</label>
                    <input type="text" name="name" class="form-control" maxlength="150" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <div class="form-check">
                        <input type="checkbox" name="is_national" class="form-check-input" value="1" id="isNational" checked>
                        <label class="form-check-label fw-semibold" for="isNational">Nasional</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="oti-btn oti-btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <div class="oti-card">
        <div class="table-responsive">
            <table class="oti-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Libur</th>
                        <th>Tipe</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holidays as $holiday)
                        <tr>
                            <td>{{ $holiday->date->translatedFormat('l, d F Y') }}</td>
                            <td class="fw-semibold">{{ $holiday->name }}</td>
                            <td>
                                @if($holiday->is_national)
                                    <span class="badge bg-danger">Nasional</span>
                                @else
                                    <span class="badge bg-info">Regional</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('holidays.destroy', $holiday) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus hari libur?')">
                                    @csrf @method('DELETE')
                                    <button class="oti-btn oti-btn-danger" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data hari libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($holidays, 'links'))
            <div class="p-3 border-top">{{ $holidays->links() }}</div>
        @endif
    </div>
</x-app-layout>
