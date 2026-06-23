<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-danger mb-0"><i class="bi bi-building me-2"></i>Data Cabang</h4>
        @if(Auth::user()->isHrd())
            <a href="{{ route('branches.create') }}" class="btn btn-danger btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Cabang</a>
        @endif
    </div>

    <div class="row g-3">
        @forelse($branches as $branch)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1">{{ $branch->name }}</h6>
                            <span class="badge bg-secondary">{{ $branch->code }}</span>
                        </div>
                        <p class="small text-muted mb-2">{{ $branch->address ?? 'Alamat tidak tersedia' }}</p>
                        <div class="d-flex justify-content-between small text-muted">
                            <span><i class="bi bi-people me-1"></i>{{ $branch->users_count }} karyawan</span>
                            @if($branch->latitude && $branch->longitude)
                                <span><i class="bi bi-geo-alt me-1"></i>GPS aktif</span>
                            @endif
                        </div>
                        @if(Auth::user()->isHrd())
                            <div class="mt-2 d-flex gap-1">
                                <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="{{ route('branches.requirements', $branch) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-sliders"></i></a>
                                <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus cabang?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">Belum ada cabang terdaftar.</div>
        @endforelse
    </div>
</x-app-layout>
