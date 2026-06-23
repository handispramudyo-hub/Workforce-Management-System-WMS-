<x-app-layout>
    @section('title', 'Data Cabang')
    @section('breadcrumb')
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Cabang</li>
    @endsection

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><i class="bi bi-building me-2" style="color:var(--oti-red);"></i>Data Cabang</h4>
        @if(Auth::user()->isHrd())
            <a href="{{ route('branches.create') }}" class="oti-btn oti-btn-primary"><i class="bi bi-plus-circle me-1"></i>Tambah Cabang</a>
        @endif
    </div>

    <div class="oti-card">
        <div class="table-responsive">
            <table class="oti-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Kota</th>
                        <th>Radius GPS</th>
                        <th>Jml Karyawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $branch->code }}</span></td>
                            <td class="fw-semibold">{{ $branch->name }}</td>
                            <td>{{ $branch->address ?? '-' }}</td>
                            <td>{{ $branch->radius_meters ? $branch->radius_meters . ' m' : '-' }}</td>
                            <td>{{ $branch->users_count }}</td>
                            <td>
                                @if(Auth::user()->isHrd())
                                    <a href="{{ route('branches.edit', $branch) }}" class="oti-btn oti-btn-outline" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-pencil"></i></a>
                                    <a href="{{ route('branches.requirements', $branch) }}" class="oti-btn oti-btn-outline" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-sliders"></i></a>
                                    <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus cabang?')">
                                        @csrf @method('DELETE')
                                        <button class="oti-btn oti-btn-danger" style="padding:4px 10px;font-size:0.8rem;"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada cabang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
