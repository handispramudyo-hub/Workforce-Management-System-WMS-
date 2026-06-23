<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Branch;
use App\Models\Leave;
use App\Models\Shift;
use App\Models\ShiftSwap;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = today();

        if ($user->isHrd()) {
            return $this->hrdDashboard($today);
        }

        if ($user->isKepalaCabang()) {
            return $this->kepalaCabangDashboard($user, $today);
        }

        return $this->karyawanDashboard($user, $today);
    }

    private function hrdDashboard($today)
    {
        $totalKaryawan = User::active()->where('role', 'karyawan')->count();
        $totalCabang = Branch::where('is_active', true)->count();
        $hadirHariIni = Attendance::whereDate('created_at', $today)->whereIn('status', ['hadir', 'terlambat'])->count();
        $terlambatHariIni = Attendance::whereDate('created_at', $today)->where('status', 'terlambat')->count();

        $branches = Branch::where('is_active', true)->get();
        $branchStats = $branches->map(function ($branch) use ($today) {
            $scheduled = Shift::where('branch_id', $branch->id)->where('date', $today)->where('is_published', true)->count();
            $checkedIn = Attendance::where('branch_id', $branch->id)->whereDate('created_at', $today)->whereNotNull('check_in')->count();
            $pct = $scheduled > 0 ? round(($checkedIn / $scheduled) * 100) : 0;
            return (object) [
                'name' => $branch->name,
                'scheduled_today' => $scheduled,
                'checked_in_today' => $checkedIn,
                'attendance_percentage' => $pct,
            ];
        });

        $pendingLeaves = Leave::pending()->count();
        $pendingSwaps = ShiftSwap::pending()->count();
        $pendingLeavesList = Leave::pending()->with(['user', 'branch', 'approver'])->orderByDesc('created_at')->take(10)->get();

        $todaySession = AttendanceSession::where('date', $today)->first();

        return view('dashboard.hrd', compact(
            'totalKaryawan', 'totalCabang', 'hadirHariIni', 'terlambatHariIni',
            'branchStats', 'pendingLeaves', 'pendingSwaps', 'today', 'todaySession', 'pendingLeavesList'
        ));
    }

    private function kepalaCabangDashboard($user, $today)
    {
        $branch = $user->branch;
        $totalKaryawan = User::active()->ofBranch($branch->id)->where('role', 'karyawan')->count();

        $scheduledToday = Shift::where('branch_id', $branch->id)->where('date', $today)->where('is_published', true)->count();
        $checkedInToday = Attendance::where('branch_id', $branch->id)->whereDate('created_at', $today)->whereNotNull('check_in')->count();
        $lateToday = Attendance::where('branch_id', $branch->id)->whereDate('created_at', $today)->where('status', 'terlambat')->count();
        $notCheckedIn = max(0, $scheduledToday - $checkedInToday);

        $absentEmployees = User::active()->ofBranch($branch->id)->where('role', 'karyawan')
            ->whereDoesntHave('attendances', fn($q) => $q->whereDate('created_at', $today))
            ->whereHas('shifts', fn($q) => $q->where('date', $today)->where('is_published', true))
            ->get();

        $pendingLeaves = Leave::pending()->ofBranch($branch->id)->count();
        $pendingSwaps = ShiftSwap::pending()->whereHas('requester', fn($q) => $q->where('branch_id', $branch->id))->count();
        $pendingLeavesList = Leave::pending()->ofBranch($branch->id)->with(['user', 'branch'])->orderByDesc('created_at')->get();
        $pendingSwapsList = ShiftSwap::pending()->whereHas('requester', fn($q) => $q->where('branch_id', $branch->id))
            ->with(['requester', 'target', 'requesterShift', 'targetShift'])->orderByDesc('created_at')->get();

        $monthlyLate = Attendance::whereMonth('created_at', $today->month)
            ->whereYear('created_at', $today->year)
            ->where('branch_id', $branch->id)
            ->where('status', 'terlambat')
            ->count();

        return view('dashboard.kepala-cabang', compact(
            'branch', 'totalKaryawan', 'scheduledToday', 'checkedInToday',
            'lateToday', 'notCheckedIn', 'absentEmployees', 'pendingLeaves',
            'pendingSwaps', 'pendingLeavesList', 'pendingSwapsList', 'monthlyLate', 'today'
        ));
    }

    private function karyawanDashboard($user, $today)
    {
        $todayShift = $user->today_shift;
        $todayAttendance = $user->today_attendance();
        $sisaCuti = $user->leave_balance;
        $skorKinerja = $user->performance_score;

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->with('shift')->latest()->take(7)->get();

        $pendingLeaves = Leave::pending()->where('user_id', $user->id)->count();

        $nextWeekShifts = Shift::where('user_id', $user->id)
            ->whereBetween('date', [$today->copy()->addDay(), $today->copy()->addDays(7)])
            ->where('is_published', true)
            ->orderBy('date')->orderBy('start_time')
            ->get();

        return view('dashboard.karyawan', compact(
            'user', 'today', 'todayShift', 'todayAttendance',
            'sisaCuti', 'skorKinerja', 'recentAttendances',
            'pendingLeaves', 'nextWeekShifts'
        ));
    }
}
