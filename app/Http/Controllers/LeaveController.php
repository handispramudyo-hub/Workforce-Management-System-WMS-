<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            $leaves = Leave::where('user_id', $user->id)->orderByDesc('created_at')->paginate(10);
            return view('leaves.index', compact('leaves'));
        }

        $branchId = $user->branch_id;

        if ($user->isHrd()) {
            $branchId = request('branch_id');
            $branches = \App\Models\Branch::where('is_active', true)->orderBy('name')->get();
        } else {
            $branches = collect();
        }

        $leaves = Leave::when($branchId, fn($q) => $q->ofBranch($branchId))
            ->with(['user', 'approver'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('leaves.index', compact('leaves', 'branches', 'branchId'));
    }

    public function create()
    {
        if (!Auth::user()->isKaryawan()) {
            abort(403);
        }
        return view('leaves.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:tahunan,sakit,menikah,melahirkan,dinas_luar,lainnya',
            'reason' => 'nullable|string',
        ]);

        $start = \Carbon\Carbon::parse($validated['start_date']);
        $end = \Carbon\Carbon::parse($validated['end_date']);
        $totalDays = $start->diffInDays($end) + 1;

        if ($validated['type'] === 'tahunan' && $user->leave_balance < $totalDays) {
            return back()->with('error', 'Saldo cuti tidak mencukupi. Sisa saldo Anda: ' . $user->leave_balance . ' hari.')->withInput();
        }

        $hasConflict = Shift::where('user_id', $user->id)
            ->whereBetween('date', [$validated['start_date'], $validated['end_date']])
            ->where('is_published', true)
            ->exists();

        if ($hasConflict) {
            return back()->with('error', 'Tanggal cuti bentrok dengan jadwal shift yang sudah dijadwalkan.')->withInput();
        }

        Leave::create([
            'user_id' => $user->id,
            'branch_id' => $user->branch_id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'type' => $validated['type'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.index')->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.');
    }

    public function approve($id)
    {
        $leave = Leave::findOrFail($id);
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        if ($user->isKepalaCabang() && $leave->branch_id !== $user->branch_id) {
            abort(403);
        }

        if ($leave->type === 'tahunan') {
            $leave->user->decrement('leave_balance', $leave->total_days);
        }

        $leave->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        // Auto-create attendance records for leave days
        $shifts = Shift::where('user_id', $leave->user_id)
            ->whereBetween('date', [$leave->start_date, $leave->end_date])
            ->get();

        foreach ($shifts as $shift) {
            $shift->attendance()->create([
                'user_id' => $leave->user_id,
                'branch_id' => $leave->branch_id,
                'status' => 'cuti',
            ]);
        }

        return redirect()->back()->with('success', 'Cuti berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $leave = Leave::findOrFail($id);
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        if ($user->isKepalaCabang() && $leave->branch_id !== $user->branch_id) {
            abort(403);
        }

        $leave->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'rejection_reason' => $request->input('rejection_reason'),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Cuti ditolak.');
    }

    public function approval()
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        $leaves = Leave::pending()
            ->when(!$user->isHrd(), fn($q) => $q->ofBranch($user->branch_id))
            ->with(['user', 'branch'])
            ->orderByDesc('created_at')
            ->get();

        return view('leaves.approval', compact('leaves'));
    }
}
