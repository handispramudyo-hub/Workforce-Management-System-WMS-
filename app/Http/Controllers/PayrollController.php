<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PayrollController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $branchId = $request->get('branch_id', $user->isHrd() ? null : $user->branch_id);

        if ($user->isHrd()) {
            $branches = Branch::where('is_active', true)->orderBy('name')->get();
        } else {
            $branches = collect();
            $branchId = $user->branch_id;
        }

        $employees = User::active()->when($branchId, fn($q) => $q->ofBranch($branchId))
            ->where('role', 'karyawan')
            ->orderBy('name')
            ->get();

        $payrollData = $employees->map(function ($employee) use ($month, $year) {
            $attendances = Attendance::where('user_id', $employee->id)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->get();

            $hadir = $attendances->whereIn('status', ['hadir'])->count();
            $terlambat = $attendances->where('status', 'terlambat')->count();
            $alpha = $attendances->where('status', 'alpha')->count();
            $cuti = $attendances->where('status', 'cuti')->count();
            $totalLateMinutes = $attendances->sum('late_minutes');
            $totalOvertimeMinutes = $attendances->sum('overtime_minutes');

            $scheduledDays = Shift::where('user_id', $employee->id)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->where('is_published', true)
                ->count();

            return (object) [
                'employee' => $employee,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'alpha' => $alpha,
                'cuti' => $cuti,
                'scheduled_days' => $scheduledDays,
                'total_late_minutes' => $totalLateMinutes,
                'total_overtime_minutes' => $totalOvertimeMinutes,
            ];
        });

        return view('payroll.index', compact('payrollData', 'branches', 'branchId', 'month', 'year'));
    }

    public function exportExcel(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $branchId = $request->get('branch_id');
        $user = Auth::user();

        if ($user->isKaryawan()) {
            abort(403);
        }

        $employees = User::active()->when($branchId, fn($q) => $q->ofBranch($branchId))
            ->where('role', 'karyawan')
            ->orderBy('name')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("Payroll $month-$year");

        $headers = ['Nama', 'Employee ID', 'Cabang', 'Posisi', 'Hari Kerja', 'Hadir', 'Terlambat', 'Alpha', 'Cuti', 'Total Telat (mnt)', 'Total Lembur (mnt)'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getStyle($col . '1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF4472C4');
            $sheet->getStyle($col . '1')->getFont()->getColor()->setARGB('FFFFFFFF');
            $col++;
        }

        $row = 2;
        foreach ($employees as $employee) {
            $attendances = Attendance::where('user_id', $employee->id)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', $year)
                ->get();

            $hadir = $attendances->whereIn('status', ['hadir'])->count();
            $terlambat = $attendances->where('status', 'terlambat')->count();
            $alpha = $attendances->where('status', 'alpha')->count();
            $cuti = $attendances->where('status', 'cuti')->count();
            $totalLateMinutes = $attendances->sum('late_minutes');
            $totalOvertimeMinutes = $attendances->sum('overtime_minutes');

            $scheduledDays = Shift::where('user_id', $employee->id)
                ->whereMonth('date', $month)->whereYear('date', $year)
                ->where('is_published', true)->count();

            $sheet->setCellValue('A' . $row, $employee->name);
            $sheet->setCellValue('B' . $row, $employee->employee_id);
            $sheet->setCellValue('C' . $row, $employee->branch?->name ?? '-');
            $sheet->setCellValue('D' . $row, ucfirst($employee->position));
            $sheet->setCellValue('E' . $row, $scheduledDays);
            $sheet->setCellValue('F' . $row, $hadir);
            $sheet->setCellValue('G' . $row, $terlambat);
            $sheet->setCellValue('H' . $row, $alpha);
            $sheet->setCellValue('I' . $row, $cuti);
            $sheet->setCellValue('J' . $row, $totalLateMinutes);
            $sheet->setCellValue('K' . $row, $totalOvertimeMinutes);
            $row++;
        }

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = "payroll_$month-$year.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $writer->save('php://output');
        exit;
    }
}
