<x-app-layout>
@section('title', 'Jadwal Shift')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('shifts.index') }}">Shift</a></li>
    <li class="breadcrumb-item active" aria-current="page">Jadwal Saya</li>
@endsection

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
    <div>
        <h4 class="fw-heading fw-bold mb-1" style="color:var(--oti-dark);">
            <i class="bi bi-calendar3 me-2" style="color:var(--oti-red);"></i>Jadwal Shift Saya
        </h4>
        <p class="text-muted mb-0 small">
            <i class="bi bi-arrow-right-short me-1"></i>{{ $startDate->translatedFormat('l, d M') }} — {{ $endDate->translatedFormat('l, d M Y') }}
        </p>
    </div>
    <div class="btn-group" role="group">
        <a href="{{ route('shifts.index', ['week' => 'this']) }}"
           class="oti-btn {{ $week === 'this' ? 'oti-btn-primary' : 'oti-btn-outline' }}"
           style="padding:0.5rem 1rem;font-size:0.85rem;">
            <i class="bi bi-chevron-left me-1"></i>Minggu Ini
        </a>
        <a href="{{ route('shifts.index', ['week' => 'next']) }}"
           class="oti-btn {{ $week === 'next' ? 'oti-btn-primary' : 'oti-btn-outline' }}"
           style="padding:0.5rem 1rem;font-size:0.85rem;">
            Minggu Depan<i class="bi bi-chevron-right ms-1"></i>
        </a>
    </div>
</div>

<div class="oti-card p-3 p-md-4">
    <div class="weekly-grid" style="overflow-x:auto;">
        @php $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; @endphp
        <div class="d-flex gap-2" style="min-width:700px;">
            @for($i = 0; $i < 7; $i++)
                @php
                    $date = $startDate->copy()->addDays($i);
                    $dayShifts = $shifts->filter(fn($s) => $s->date->isSameDay($date));
                    $isToday = $date->isToday();
                @endphp
                <div class="flex-fill" style="min-width:90px;">
                    <div class="text-center py-2 px-1 rounded-3 mb-2 {{ $isToday ? 'bg-danger bg-opacity-10' : '' }}" style="{{ $isToday ? 'border:2px solid var(--oti-red);' : '' }}">
                        <div class="text-muted text-uppercase fw-semibold" style="font-size:0.65rem;letter-spacing:0.5px;">{{ $dayNames[$i] }}</div>
                        <div class="fw-heading fw-bold" style="font-size:1.5rem;line-height:1.2;">{{ $date->format('d') }}</div>
                        @if($isToday)
                            <span class="oti-badge-hadir" style="font-size:0.6rem;padding:2px 8px;">Hari Ini</span>
                        @endif
                    </div>
                    <div class="d-flex flex-column gap-1">
                        @forelse($dayShifts as $shift)
                            <div class="rounded-3 p-2 text-center" style="background:#ffebee;border-left:3px solid var(--oti-red);">
                                <div class="mb-1">{!! $shift->shift_badge !!}</div>
                                <div class="fw-semibold" style="font-size:0.8rem;font-family:'Inter',sans-serif;">
                                    {{ $shift->start_time->format('H:i') }}
                                </div>
                                <div class="text-muted" style="font-size:0.65rem;line-height:1;">—</div>
                                <div class="fw-semibold" style="font-size:0.8rem;font-family:'Inter',sans-serif;">
                                    {{ $shift->end_time->format('H:i') }}
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 px-1 rounded-3" style="background:#fafafa;">
                                <i class="bi bi-dash-circle text-muted" style="font-size:1rem;"></i>
                                <div class="text-muted" style="font-size:0.7rem;">Off</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
</x-app-layout>
