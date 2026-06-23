<x-app-layout>
    @section('title', 'Edit Karyawan')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Data Karyawan</a></li>
        <li class="breadcrumb-item active">Edit Karyawan</li>
    @endsection

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4"><i class="bi bi-pencil me-2" style="color:var(--oti-red);"></i>Edit Karyawan: {{ $employee->name }}</h4>
            <div class="oti-card">
                <div class="card-body">
                    <form action="{{ route('employees.update', $employee) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" name="employee_id" class="form-control" value="{{ $employee->employee_id }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Password (kosongkan jika tidak diubah)</label>
                                <input type="password" name="password" class="form-control" min="8">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Role</label>
                                <select name="role" class="form-select">
                                    <option value="karyawan" {{ $employee->role === 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                                    <option value="kepala_cabang" {{ $employee->role === 'kepala_cabang' ? 'selected' : '' }}>Kepala Cabang</option>
                                    <option value="hrd" {{ $employee->role === 'hrd' ? 'selected' : '' }}>HRD</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Posisi</label>
                                <select name="position" class="form-select">
                                    <option value="kasir" {{ $employee->position === 'kasir' ? 'selected' : '' }}>Kasir</option>
                                    <option value="dapur" {{ $employee->position === 'dapur' ? 'selected' : '' }}>Dapur</option>
                                    <option value="supervisor" {{ $employee->position === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                                    <option value="manager" {{ $employee->position === 'manager' ? 'selected' : '' }}>Manager</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Cabang</label>
                                <select name="branch_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}" {{ $employee->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Saldo Cuti</label>
                                <input type="number" name="leave_balance" class="form-control" value="{{ $employee->leave_balance }}" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Masuk</label>
                                <input type="date" name="join_date" class="form-control" value="{{ $employee->join_date ? $employee->join_date->format('Y-m-d') : '' }}">
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" id="activeCheck" {{ $employee->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="activeCheck">Aktif</label>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employees.index') }}" class="oti-btn oti-btn-outline">Batal</a>
                            <button type="submit" class="oti-btn oti-btn-primary">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
