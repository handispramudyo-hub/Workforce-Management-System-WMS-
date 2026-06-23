<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-danger mb-1"><i class="bi bi-calendar3 me-2"></i>Jadwal Shift Saya</h4>
            <p class="text-muted mb-0">{{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('shifts.index', ['week' => 'this']) }}" class="btn btn-sm {{ $week === 'this' ? 'btn-danger' : 'btn-outline-danger' }}">Minggu Ini</a>
            <a href="{{ route('shifts.index', ['week' => 'next']) }}" class="btn btn-sm {{ $week === 'next' ? 'btn-danger' : 'btn-outline-danger' }}">Minggu Depan</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @forelse($shifts as $shift)
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom {{ $shift->date->isToday() ? 'bg-danger bg-opacity-10' : '' }}">
                    <div>
                        <div class="fw-semibold">{{ $shift->date->translatedFormat('l, d F Y') }}</div>
                        @if($shift->date->isToday())
                            <span class="badge bg-danger">Hari Ini</span>
                        @endif
                    </div>
                    <div class="text-end">
                        <span class="badge bg-danger fs-6">
                            {{ $shift->start_time->format('H:i') }} — {{ $shift->end_time->format('H:i') }}
                        </span>
                        <div class="text-muted small mt-1">{{ ucfirst($shift->shift_type) }}</div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Tidak ada jadwal shift minggu ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
