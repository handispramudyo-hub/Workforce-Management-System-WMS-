<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-calendar-heart me-2"></i>Hari Libur Nasional</h4>
        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addHolidayModal">
            <i class="bi bi-plus-circle me-1"></i>Tambah Hari Libur
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Tanggal</th><th>Nama Hari Libur</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($holidays as $holiday)
                        <tr>
                            <td>{{ $holiday->date->translatedFormat('l, d F Y') }}</td>
                            <td class="fw-semibold">{{ $holiday->name }}</td>
                            <td>
                                <form action="{{ route('holidays.destroy', $holiday) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus hari libur?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data hari libur.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $holidays->links() }}</div>
    </div>

    <div class="modal fade" id="addHolidayModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('holidays.store') }}" method="POST">
                    @csrf
                    <div class="modal-header"><h5 class="modal-title">Tambah Hari Libur</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Hari Libur</label>
                            <input type="text" name="name" class="form-control" maxlength="150" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
