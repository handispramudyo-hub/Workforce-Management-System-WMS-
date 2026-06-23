<?php

namespace Database\Seeders;

use App\Models\AttendanceSession;
use Illuminate\Database\Seeder;

class AttendanceSessionSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();

        $dates = [$today, $today->copy()->addDay(), $today->copy()->addDays(2), $today->copy()->addDays(3), $today->copy()->addDays(4)];

        foreach ($dates as $date) {
            AttendanceSession::create([
                'branch_id' => null,
                'date' => $date,
                'check_in_start' => '07:00',
                'check_in_end' => '15:00',
                'check_out_start' => '15:00',
                'check_out_end' => '22:00',
                'is_active' => true,
                'created_by' => 1,
                'notes' => 'Sesi absensi gabungan pagi & siang',
            ]);
        }
    }
}
