<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:hrd');
    }

    public function index()
    {
        $employees = User::orderBy('name')->with('branch')->paginate(20);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('employees.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'employee_id' => 'required|unique:users',
            'phone' => 'nullable|max:20',
            'password' => 'required|min:8',
            'role' => 'required|in:karyawan,kepala_cabang,hrd',
            'position' => 'required|in:kasir,dapur,supervisor,manager',
            'branch_id' => 'nullable|exists:branches,id',
            'leave_balance' => 'nullable|integer|min:0',
            'join_date' => 'nullable|date',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(User $employee)
    {
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('employees.edit', compact('employee', 'branches'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'employee_id' => 'required|unique:users,employee_id,' . $employee->id,
            'phone' => 'nullable|max:20',
            'role' => 'required|in:karyawan,kepala_cabang,hrd',
            'position' => 'required|in:kasir,dapur,supervisor,manager',
            'branch_id' => 'nullable|exists:branches,id',
            'leave_balance' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'join_date' => 'nullable|date',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(User $employee)
    {
        $employee->update(['is_active' => false]);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dinonaktifkan.');
    }
}
