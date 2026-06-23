<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-people me-2"></i>Data Karyawan</h4>
        <a href="{{ route('employees.create') }}" class="btn btn-danger btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Karyawan</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Posisi</th><th>Cabang</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td class="small">{{ $emp->employee_id }}</td>
                            <td class="fw-semibold">{{ $emp->name }}</td>
                            <td class="small">{{ $emp->email }}</td>
                            <td><span class="badge bg-{{ $emp->role === 'hrd' ? 'danger' : ($emp->role === 'kepala_cabang' ? 'warning' : 'info') }}">{{ str_replace('_', ' ', ucfirst($emp->role)) }}</span></td>
                            <td>{{ ucfirst($emp->position) }}</td>
                            <td><span class="badge bg-secondary">{{ $emp->branch->code ?? '-' }}</span></td>
                            <td>{!! $emp->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>' !!}</td>
                            <td>
                                <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan karyawan?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-person-x"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $employees->links() }}</div>
    </div>
</x-app-layout>
