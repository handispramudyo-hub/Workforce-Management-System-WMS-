<x-app-layout>
    @section('title', 'Data Karyawan')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Karyawan</li>
    @endsection

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-people me-2" style="color:var(--oti-red);"></i>Data Karyawan</h4>
        <a href="{{ route('employees.create') }}" class="oti-btn oti-btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Karyawan</a>
    </div>

    <div class="oti-card mb-3">
        <div class="card-body">
            <form action="{{ route('employees.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">Cari Karyawan</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama, NIK, atau Email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="oti-btn oti-btn-primary w-100" style="padding:8px 16px;"><i class="bi bi-search me-1"></i>Cari</button>
                </div>
                @if(request('search'))
                    <div class="col-md-2">
                        <a href="{{ route('employees.index') }}" class="oti-btn oti-btn-outline w-100" style="padding:8px 16px;"><i class="bi bi-x-circle me-1"></i>Reset</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="oti-card">
        <div class="table-responsive">
            <table class="oti-table">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Cabang</th>
                        <th>Role</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td class="small">{{ $emp->employee_id }}</td>
                            <td class="fw-semibold">{{ $emp->name }}</td>
                            <td class="small">{{ $emp->email }}</td>
                            <td><span class="badge bg-secondary">{{ $emp->branch->code ?? '-' }}</span></td>
                            <td><span class="badge bg-{{ $emp->role === 'hrd' ? 'danger' : ($emp->role === 'kepala_cabang' ? 'warning text-dark' : 'info') }}">{{ str_replace('_', ' ', ucfirst($emp->role)) }}</span></td>
                            <td>{{ ucfirst($emp->position) }}</td>
                            <td>
                                @if($emp->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('employees.edit', $emp) }}" class="oti-btn oti-btn-outline" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan karyawan?')">
                                    @csrf @method('DELETE')
                                    <button class="oti-btn oti-btn-danger" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-person-x"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($employees, 'links'))
            <div class="p-3 border-top">{{ $employees->links() }}</div>
        @endif
    </div>
</x-app-layout>
