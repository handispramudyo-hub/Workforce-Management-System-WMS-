<?php

namespace App\Http\Controllers;

use App\Models\ShiftSwap;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShiftSwapController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            $swaps = ShiftSwap::where('requester_id', $user->id)
                ->orWhere('target_id', $user->id)
                ->with(['requester', 'target', 'requesterShift', 'targetShift'])
                ->orderByDesc('created_at')
                ->paginate(10);
            return view('shift-swaps.index', compact('swaps'));
        }

        $branchId = request('branch_id', $user->branch_id);

        $swaps = ShiftSwap::when($user->isKepalaCabang(), fn($q) => $q->whereHas('requester', fn($q2) => $q2->where('branch_id', $branchId)))
            ->when($user->isHrd() && $branchId, fn($q) => $q->whereHas('requester', fn($q2) => $q2->where('branch_id', $branchId)))
            ->with(['requester', 'target', 'requesterShift', 'targetShift'])
            ->orderByDesc('created_at')
            ->paginate(15);

        $branches = $user->isHrd() ? \App\Models\Branch::where('is_active', true)->orderBy('name')->get() : collect();

        return view('shift-swaps.index', compact('swaps', 'branches', 'branchId'));
    }

    public function create()
    {
        $user = Auth::user();

        if (!$user->isKaryawan()) {
            abort(403);
        }

        $myShifts = Shift::where('user_id', $user->id)
            ->where('date', '>=', today())
            ->where('is_published', true)
            ->whereDoesntHave('attendance')
            ->orderBy('date')
            ->get();

        $colleagues = User::active()
            ->ofBranch($user->branch_id)
            ->where('role', 'karyawan')
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->get();

        return view('shift-swaps.create', compact('myShifts', 'colleagues'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'target_id' => 'required|exists:users,id',
            'requester_shift_id' => 'required|exists:shifts,id',
            'target_shift_id' => 'required|exists:shifts,id',
            'reason' => 'nullable|string',
        ]);

        $requesterShift = Shift::findOrFail($validated['requester_shift_id']);
        $targetShift = Shift::findOrFail($validated['target_shift_id']);

        if ($requesterShift->user_id !== $user->id) {
            return back()->with('error', 'Shift yang dipilih bukan milik Anda.');
        }

        if ($targetShift->user_id != $validated['target_id']) {
            return back()->with('error', 'Shift target tidak valid.');
        }

        ShiftSwap::create([
            'requester_id' => $user->id,
            'target_id' => $validated['target_id'],
            'requester_shift_id' => $validated['requester_shift_id'],
            'target_shift_id' => $validated['target_shift_id'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('shift-swaps.index')->with('success', 'Permintaan tukar shift berhasil dikirim.');
    }

    public function approve($id)
    {
        $swap = ShiftSwap::findOrFail($id);
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        if ($user->isKepalaCabang() && $swap->requester->branch_id !== $user->branch_id) {
            abort(403);
        }

        $requesterShift = $swap->requesterShift;
        $targetShift = $swap->targetShift;

        $tempDate = $requesterShift->date;
        $tempStart = $requesterShift->start_time;
        $tempEnd = $requesterShift->end_time;
        $tempType = $requesterShift->shift_type;

        $requesterShift->update([
            'date' => $targetShift->date,
            'start_time' => $targetShift->start_time,
            'end_time' => $targetShift->end_time,
            'shift_type' => $targetShift->shift_type,
        ]);
        $targetShift->update([
            'date' => $tempDate,
            'start_time' => $tempStart,
            'end_time' => $tempEnd,
            'shift_type' => $tempType,
        ]);

        $swap->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Tukar shift berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $swap = ShiftSwap::findOrFail($id);
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        if ($user->isKepalaCabang() && $swap->requester->branch_id !== $user->branch_id) {
            abort(403);
        }

        $swap->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'rejection_reason' => $request->input('rejection_reason'),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Tukar shift ditolak.');
    }
}
