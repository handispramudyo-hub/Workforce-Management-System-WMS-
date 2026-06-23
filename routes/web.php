<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceSessionController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ShiftSwapController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::patch('/shifts/{id}/publish', [ShiftController::class, 'publish'])->name('shifts.publish');
    Route::delete('/shifts/{id}', [ShiftController::class, 'destroy'])->name('shifts.destroy');

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::patch('/leaves/{id}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::patch('/leaves/{id}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    Route::get('/leaves/approval', [LeaveController::class, 'approval'])->name('leaves.approval');

    Route::get('/shift-swaps', [ShiftSwapController::class, 'index'])->name('shift-swaps.index');
    Route::get('/shift-swaps/create', [ShiftSwapController::class, 'create'])->name('shift-swaps.create');
    Route::post('/shift-swaps', [ShiftSwapController::class, 'store'])->name('shift-swaps.store');
    Route::patch('/shift-swaps/{id}/approve', [ShiftSwapController::class, 'approve'])->name('shift-swaps.approve');
    Route::patch('/shift-swaps/{id}/reject', [ShiftSwapController::class, 'reject'])->name('shift-swaps.reject');

    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/export-excel', [PayrollController::class, 'exportExcel'])->name('payroll.export-excel');

    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::middleware('role:hrd')->group(function () {
        Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
        Route::get('/branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit');
        Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');
        Route::get('/branches/{branch}/requirements', [BranchController::class, 'requirements'])->name('branches.requirements');
        Route::put('/branches/{branch}/requirements', [BranchController::class, 'updateRequirements'])->name('branches.update-requirements');

        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

        Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
        Route::post('/holidays', [HolidayController::class, 'store'])->name('holidays.store');
        Route::delete('/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

        Route::get('/attendance-sessions', [AttendanceSessionController::class, 'index'])->name('attendance-sessions.index');
        Route::get('/attendance-sessions/create', [AttendanceSessionController::class, 'create'])->name('attendance-sessions.create');
        Route::post('/attendance-sessions', [AttendanceSessionController::class, 'store'])->name('attendance-sessions.store');
        Route::get('/attendance-sessions/{attendanceSession}/edit', [AttendanceSessionController::class, 'edit'])->name('attendance-sessions.edit');
        Route::put('/attendance-sessions/{attendanceSession}', [AttendanceSessionController::class, 'update'])->name('attendance-sessions.update');
        Route::delete('/attendance-sessions/{attendanceSession}', [AttendanceSessionController::class, 'destroy'])->name('attendance-sessions.destroy');
        Route::patch('/attendance-sessions/{attendanceSession}/toggle', [AttendanceSessionController::class, 'toggle'])->name('attendance-sessions.toggle');
    });
});

Route::middleware('auth')->get('/api/employees/{employee}/shifts', function (App\Models\User $employee) {
    return $employee->shifts()
        ->where('date', '>=', today())
        ->where('is_published', true)
        ->whereDoesntHave('attendance')
        ->orderBy('date')
        ->get(['id', 'date', 'start_time', 'end_time', 'shift_type']);
})->name('api.employees.shifts');

require __DIR__.'/auth.php';
