<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $employees = User::where('role', 'karyawan')->where('is_active', true)->get();
        $today = today();

        for ($weekOffset = 0; $weekOffset < 2; $weekOffset++) {
            $startDate = $today->copy()->startOfWeek(Carbon::MONDAY)->addWeeks($weekOffset);

            for ($day = 0; $day < 7; $day++) {
                $date = $startDate->copy()->addDays($day);
                if ($date->lt($today)) continue;

                foreach ($employees->chunk(2) as $chunkIndex => $pair) {
                    $shiftType = $chunkIndex === 0 ? 'pagi' : 'siang';
                    $startTime = $shiftType === 'pagi' ? '08:00' : '14:00';
                    $endTime = $shiftType === 'pagi' ? '15:00' : '21:00';

                    foreach ($pair as $employee) {
                        Shift::create([
                            'user_id' => $employee->id,
                            'branch_id' => $employee->branch_id,
                            'date' => $date,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'shift_type' => $shiftType,
                            'is_published' => true,
                        ]);
                    }
                }
            }
        }

        $this->command->info('Shift berhasil di-seed: ' . Shift::count() . ' total.');
    }
}
