<x-app-layout>
    @section('title', 'Tambah Karyawan')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Data Karyawan</a></li>
        <li class="breadcrumb-item active">Tambah Karyawan</li>
    @endsection

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4"><i class="bi bi-person-plus me-2" style="color:var(--oti-red);"></i>Tambah Karyawan</h4>
            <div class="oti-card">
                <div class="card-body">
                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" name="employee_id" class="form-control" placeholder="EMP-XXX" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" required min="8">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="karyawan">Karyawan</option>
                                    <option value="kepala_cabang">Kepala Cabang</option>
                                    <option value="hrd">HRD</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Posisi</label>
                                <select name="position" class="form-select" required>
                                    <option value="kasir">Kasir</option>
                                    <option value="dapur">Dapur</option>
                                    <option value="supervisor">Supervisor</option>
                                    <option value="manager">Manager</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Cabang</label>
                                <select name="branch_id" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach($branches as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Saldo Cuti</label>
                                <input type="number" name="leave_balance" class="form-control" value="12" min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Masuk</label>
                                <input type="date" name="join_date" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employees.index') }}" class="oti-btn oti-btn-outline">Batal</a>
                            <button type="submit" class="oti-btn oti-btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
