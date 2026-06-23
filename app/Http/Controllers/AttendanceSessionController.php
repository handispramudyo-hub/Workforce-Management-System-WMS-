<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = AttendanceSession::with(['branch', 'creator']);

        $branchId = $request->get('branch_id');
        $date = $request->get('date', today()->format('Y-m-d'));

        if ($branchId) {
            $query->where(fn($q) => $q->where('branch_id', $branchId)->orWhereNull('branch_id'));
        }

        $query->where('date', $date);

        $sessions = $query->orderBy('date', 'desc')->orderBy('created_at', 'desc')->get();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('attendance-sessions.index', compact('sessions', 'branches', 'branchId', 'date'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('attendance-sessions.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'date' => 'required|date',
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i|after:check_in_start',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i|after:check_out_start',
            'notes' => 'nullable|string|max:500',
        ]);

        $exists = AttendanceSession::where('branch_id', $data['branch_id'])
            ->where('date', $data['date'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['date' => 'Sesi absensi sudah ada untuk cabang ini pada tanggal tersebut.'])->withInput();
        }

        $data['created_by'] = Auth::id();
        $data['is_active'] = $request->boolean('is_active', true);

        AttendanceSession::create($data);

        return redirect()->route('attendance-sessions.index')
            ->with('success', 'Sesi absensi berhasil dibuat.');
    }

    public function edit(AttendanceSession $attendanceSession)
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('attendance-sessions.edit', compact('attendanceSession', 'branches'));
    }

    public function update(Request $request, AttendanceSession $attendanceSession)
    {
        $data = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'date' => 'required|date',
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i|after:check_in_start',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i|after:check_out_start',
            'notes' => 'nullable|string|max:500',
        ]);

        $exists = AttendanceSession::where('branch_id', $data['branch_id'])
            ->where('date', $data['date'])
            ->where('id', '!=', $attendanceSession->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['date' => 'Sesi absensi sudah ada untuk cabang ini pada tanggal tersebut.'])->withInput();
        }

        $data['is_active'] = $request->boolean('is_active', $attendanceSession->is_active);

        $attendanceSession->update($data);

        return redirect()->route('attendance-sessions.index')
            ->with('success', 'Sesi absensi berhasil diperbarui.');
    }

    public function destroy(AttendanceSession $attendanceSession)
    {
        $attendanceSession->delete();

        return redirect()->route('attendance-sessions.index')
            ->with('success', 'Sesi absensi berhasil dihapus.');
    }

    public function toggle(AttendanceSession $attendanceSession)
    {
        $attendanceSession->update([
            'is_active' => !$attendanceSession->is_active,
        ]);

        $status = $attendanceSession->fresh()->is_active ? 'dibuka' : 'ditutup';

        return redirect()->route('attendance-sessions.index')
            ->with('success', "Sesi absensi berhasil {$status}.");
    }
}
