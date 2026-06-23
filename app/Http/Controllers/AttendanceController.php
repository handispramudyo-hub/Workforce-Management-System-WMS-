<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Shift;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = today();

        if ($user->isKaryawan()) {
            $month = $request->get('month', now()->month);
            $year = $request->get('year', now()->year);

            $attendances = Attendance::where('user_id', $user->id)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->with('shift')
                ->orderByDesc('created_at')
                ->paginate(15);

            $hadir = Attendance::where('user_id', $user->id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->whereIn('status', ['hadir', 'terlambat'])->count();
            $terlambat = Attendance::where('user_id', $user->id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->where('status', 'terlambat')->count();
            $alpha = Attendance::where('user_id', $user->id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->where('status', 'alpha')->count();
            $totalLateMinutes = Attendance::where('user_id', $user->id)->whereMonth('created_at', $month)->whereYear('created_at', $year)->sum('late_minutes');

            $todaySession = AttendanceSession::where('date', $today)
                ->where(fn($q) => $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id'))
                ->first();

            return view('attendance.karyawan', compact('user', 'attendances', 'month', 'year', 'hadir', 'terlambat', 'alpha', 'totalLateMinutes', 'todaySession', 'today'));
        }

        $branchId = $request->get('branch_id', $user->branch_id);

        if ($user->isHrd()) {
            $branches = Branch::where('is_active', true)->orderBy('name')->get();
        } else {
            $branches = collect();
            $branchId = $user->branch_id;
        }

        $date = $request->get('date', $today->format('Y-m-d'));

        $attendances = Attendance::where('branch_id', $branchId)
            ->whereDate('created_at', $date)
            ->with(['user', 'shift', 'branch'])
            ->orderByDesc('check_in')
            ->get();

        $scheduledCount = Shift::where('branch_id', $branchId)->where('date', $date)->where('is_published', true)->count();
        $checkedInCount = $attendances->whereNotNull('check_in')->count();
        $lateCount = $attendances->where('status', 'terlambat')->count();

        $todaySession = AttendanceSession::where('date', $date)
            ->where(fn($q) => $q->where('branch_id', $branchId)->orWhereNull('branch_id'))
            ->first();

        if ($user->isHrd()) {
            return view('attendance.hrd', compact(
                'attendances', 'branches', 'branchId', 'date',
                'scheduledCount', 'checkedInCount', 'lateCount', 'todaySession', 'today'
            ));
        }

        return view('attendance.rekap', compact(
            'attendances', 'branches', 'branchId', 'date',
            'scheduledCount', 'checkedInCount', 'lateCount', 'todaySession', 'today'
        ));
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $shift = $user->today_shift;

        if (!$shift) {
            return back()->with('error', 'Tidak ada jadwal shift hari ini.');
        }

        if ($user->hasCheckedInToday()) {
            return back()->with('error', 'Anda sudah melakukan check-in hari ini.');
        }

        $session = AttendanceSession::where('date', today())
            ->where(fn($q) => $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id'))
            ->active()
            ->first();

        if (!$session) {
            return back()->with('error', 'Sesi absensi belum dibuka oleh HRD.');
        }

        if (!$session->isCheckInOpen()) {
            return back()->with('error', 'Waktu check-in telah berakhir (jadwal: ' . substr($session->check_in_start, 0, 5) . ' - ' . substr($session->check_in_end, 0, 5) . ').');
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $distance = null;
        $status = 'hadir';
        $lateMinutes = 0;

        if ($latitude && $longitude && $user->branch) {
            $branchLat = $user->branch->latitude;
            $branchLng = $user->branch->longitude;
            $radius = $user->branch->radius_meters;

            $distance = $this->calculateDistance($latitude, $longitude, $branchLat, $branchLng);

            if ($distance > $radius) {
                return back()->with('error', 'Anda di luar area cabang. Jarak Anda ' . round($distance) . 'm dari cabang (maksimal ' . $radius . 'm).');
            }
        }

        $shiftStart = Carbon::parse($shift->date->format('Y-m-d') . ' ' . $shift->start_time->format('H:i'));
        $now = now();

        if ($now->gt($shiftStart)) {
            $lateMinutes = $now->diffInMinutes($shiftStart);
            if ($lateMinutes > 0) {
                $status = 'terlambat';
            }
        }

        Attendance::create([
            'shift_id' => $shift->id,
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'check_in' => $now,
            'check_in_latitude' => $latitude,
            'check_in_longitude' => $longitude,
            'check_in_distance_meters' => $distance ? round($distance) : null,
            'status' => $status,
            'late_minutes' => $lateMinutes,
        ]);

        $msg = $status === 'terlambat'
            ? 'Check-in berhasil. Anda terlambat ' . $lateMinutes . ' menit.'
            : 'Check-in berhasil. Selamat bekerja!';

        return redirect()->route('dashboard')->with('success', $msg);
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();

        $session = AttendanceSession::where('date', today())
            ->where(fn($q) => $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id'))
            ->active()
            ->first();

        if (!$session) {
            return back()->with('error', 'Sesi absensi belum dibuka oleh HRD.');
        }

        if (!$session->isCheckOutOpen()) {
            return back()->with('error', 'Waktu check-out belum dibuka atau telah berakhir (jadwal: ' . substr($session->check_out_start, 0, 5) . ' - ' . substr($session->check_out_end, 0, 5) . ').');
        }

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Anda belum check-in atau sudah check-out.');
        }

        $now = now();
        $shiftEnd = Carbon::parse($attendance->shift->date->format('Y-m-d') . ' ' . $attendance->shift->end_time->format('H:i'));
        $overtimeMinutes = 0;

        if ($now->gt($shiftEnd)) {
            $overtimeMinutes = $now->diffInMinutes($shiftEnd);
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $attendance->update([
            'check_out' => $now,
            'check_out_latitude' => $latitude,
            'check_out_longitude' => $longitude,
            'overtime_minutes' => $overtimeMinutes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Check-out berhasil. Lembur ' . $overtimeMinutes . ' menit.');
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
