<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold text-danger mb-4"><i class="bi bi-pencil me-2"></i>Edit Cabang</h4>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('branches.update', $branch) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Cabang</label>
                                <input type="text" name="name" class="form-control" value="{{ $branch->name }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Kode Cabang</label>
                                <input type="text" name="code" class="form-control" value="{{ $branch->code }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Radius GPS (m)</label>
                                <input type="number" name="radius_meters" class="form-control" value="{{ $branch->radius_meters }}" min="10" max="1000">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" class="form-control" rows="2">{{ $branch->address }}</textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="{{ $branch->latitude }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="{{ $branch->longitude }}">
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1" id="activeCheck" {{ $branch->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="activeCheck">Aktif</label>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-danger">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
