<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use App\Models\Branch;
use App\Models\BranchShiftRequirement;
use App\Models\NationalHoliday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $week = $request->get('week', 'this');

        if ($week === 'next') {
            $startDate = today()->addWeek()->startOfWeek(Carbon::MONDAY);
        } else {
            $startDate = today()->startOfWeek(Carbon::MONDAY);
        }
        $endDate = $startDate->copy()->endOfWeek(Carbon::SUNDAY);

        if ($user->isKaryawan()) {
            $shifts = Shift::where('user_id', $user->id)
                ->whereBetween('date', [$startDate, $endDate])
                ->where('is_published', true)
                ->orderBy('date')->orderBy('start_time')
                ->get();
            return view('shifts.karyawan', compact('shifts', 'startDate', 'endDate', 'week'));
        }

        $branchId = $request->get('branch_id', $user->branch_id);

        if ($user->isHrd()) {
            $branches = Branch::where('is_active', true)->orderBy('name')->get();
        } else {
            $branches = collect();
            $branchId = $user->branch_id;
        }

        $employees = User::active()->ofBranch($branchId)->where('role', 'karyawan')->orderBy('name')->get();
        $shifts = Shift::where('branch_id', $branchId)
            ->whereBetween('date', [$startDate, $endDate])
            ->with('user')
            ->orderBy('date')->orderBy('start_time')
            ->get()
            ->groupBy('date');

        $warnings = [];
        foreach ($shifts as $date => $dayShifts) {
            $parsedDate = Carbon::parse($date);
            $dayType = NationalHoliday::getDayType($parsedDate);
            $requirements = BranchShiftRequirement::where('branch_id', $branchId)
                ->where('day_type', $dayType)->get();

            foreach ($requirements as $req) {
                $count = $dayShifts->filter(fn($s) =>
                    $s->start_time->format('H:i') === $req->start_time->format('H:i')
                )->count();
                if ($count < $req->min_total) {
                    $warnings[] = [
                        'date' => $date,
                        'shift' => $req->shift_name,
                        'current' => $count,
                        'required' => $req->min_total,
                    ];
                }
            }
        }

        return view('shifts.manage', compact(
            'shifts', 'employees', 'branches', 'branchId',
            'startDate', 'endDate', 'week', 'warnings'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $user = User::findOrFail($validated['user_id']);

        $shiftType = $request->input('shift_type', 'regular');
        if ($shiftType === 'auto') {
            $hour = (int) substr($validated['start_time'], 0, 2);
            $shiftType = $hour < 12 ? 'pagi' : 'siang';
        }

        Shift::create([
            'user_id' => $validated['user_id'],
            'branch_id' => $user->branch_id,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'shift_type' => $shiftType,
            'is_published' => true,
        ]);

        return redirect()->back()->with('success', 'Jadwal shift berhasil ditambahkan.');
    }

    public function publish($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->update(['is_published' => true]);
        return redirect()->back()->with('success', 'Jadwal shift telah dipublikasikan.');
    }

    public function destroy($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->delete();
        return redirect()->back()->with('success', 'Jadwal shift berhasil dihapus.');
    }
}
