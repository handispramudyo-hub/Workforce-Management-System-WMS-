<x-app-layout>
@section('title', 'Payroll')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Payroll</li>
@endsection

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h4 class="fw-bold mb-0" style="font-family:'Poppins',sans-serif;">
        <i class="bi bi-cash-stack me-2" style="color:var(--oti-red);"></i>Laporan Payroll
    </h4>
</div>

<form method="GET" action="{{ route('payroll.index') }}" class="mb-4">
    <div class="row g-2 align-items-end">
        @if(isset($branches) && $branches->count() > 0)
        <div class="col-auto">
            <label class="form-label small mb-1 fw-semibold text-muted">Cabang</label>
            <select name="branch_id" class="form-select form-select-sm" style="width:auto;">
                <option value="">Semua Cabang</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="col-auto">
            <label class="form-label small mb-1 fw-semibold text-muted">Bulan</label>
            <select name="month" class="form-select form-select-sm" style="width:auto;">
                @php $months = [1 => 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] @endphp
                @foreach($months as $i => $m)
                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <label class="form-label small mb-1 fw-semibold text-muted">Tahun</label>
            <select name="year" class="form-select form-select-sm" style="width:auto;">
                @for($y = 2024; $y <= 2026; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="oti-btn-primary" style="padding:6px 16px;font-size:0.85rem;">
                <i class="bi bi-funnel me-1"></i>Filter
            </button>
            <a href="{{ route('payroll.export-excel', ['branch_id' => $branchId, 'month' => $month, 'year' => $year]) }}" class="oti-btn-success" style="padding:6px 16px;font-size:0.85rem;text-decoration:none;display:inline-flex;align-items:center;">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </a>
        </div>
    </div>
</form>

@php
    $totalHadir = $payrollData->sum('hadir');
    $totalTerlambat = $payrollData->sum('terlambat');
    $totalAlpha = $payrollData->sum('alpha');
    $totalLembur = $payrollData->sum('total_overtime_minutes');
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#E8F5E9;color:#2E7D32;font-size:1.5rem;">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $totalHadir }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Total Hadir</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#FFF3E0;color:#E65100;font-size:1.5rem;">
                <i class="bi bi-clock"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $totalTerlambat }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Total Terlambat</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#FFEBEE;color:#C62828;font-size:1.5rem;">
                <i class="bi bi-x-circle"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $totalAlpha }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Total Alpha</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="oti-card p-3 d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:48px;height:48px;background:#E3F2FD;color:#1565C0;font-size:1.5rem;">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:700;line-height:1.2;">{{ $totalLembur }}</div>
                <div style="font-size:0.8rem;color:#6c757d;font-weight:500;">Total Lembur (mnt)</div>
            </div>
        </div>
    </div>
</div>

<div class="oti-card p-0">
    <div class="table-responsive">
        <table class="oti-table mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Cabang</th>
                    <th>Posisi</th>
                    <th>Hari Kerja</th>
                    <th>Hadir</th>
                    <th>Terlambat</th>
                    <th>Alpha</th>
                    <th>Cuti</th>
                    <th>Telat (mnt)</th>
                    <th>Lembur (mnt)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrollData as $data)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:32px;height:32px;background:var(--oti-red);color:#fff;font-size:0.75rem;font-weight:700;">
                                    {{ strtoupper(substr($data->employee->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $data->employee->name }}</span>
                            </div>
                        </td>
                        <td class="small">{{ $data->employee->employee_id }}</td>
                        <td><span class="badge bg-secondary">{{ $data->employee->branch->code ?? '-' }}</span></td>
                        <td>{{ ucfirst($data->employee->position) }}</td>
                        <td class="fw-semibold">{{ $data->scheduled_days }}</td>
                        <td class="text-success fw-bold">{{ $data->hadir }}</td>
                        <td class="text-warning fw-bold">{{ $data->terlambat }}</td>
                        <td class="text-danger fw-bold">{{ $data->alpha }}</td>
                        <td>{{ $data->cuti }}</td>
                        <td>{{ $data->total_late_minutes }}</td>
                        <td>{{ $data->total_overtime_minutes }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Pilih cabang dan periode untuk melihat data payroll
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
