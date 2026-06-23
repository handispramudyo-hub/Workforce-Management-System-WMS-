<x-app-layout>
    @section('title', 'Tambah Cabang')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('branches.index') }}">Data Cabang</a></li>
        <li class="breadcrumb-item active">Tambah Cabang</li>
    @endsection

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2" style="color:var(--oti-red);"></i>Tambah Cabang</h4>
            <div class="oti-card">
                <div class="card-body">
                    <form action="{{ route('branches.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Cabang</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Kode Cabang</label>
                                <input type="text" name="code" class="form-control" placeholder="OTI-SMG-BMN" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Radius Meter</label>
                                <input type="number" name="radius_meters" class="form-control" value="100" min="10" max="1000">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Latitude</label>
                                <input type="number" step="any" name="latitude" class="form-control" placeholder="-6.9903">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Longitude</label>
                                <input type="number" step="any" name="longitude" class="form-control" placeholder="110.4218">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('branches.index') }}" class="oti-btn oti-btn-outline">Batal</a>
                            <button type="submit" class="oti-btn oti-btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
