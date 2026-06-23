<?php

namespace Database\Seeders;

use App\Models\AttendanceSession;
use Illuminate\Database\Seeder;

class AttendanceSessionSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();

        AttendanceSession::create([
            'branch_id' => null,
            'date' => $today,
            'check_in_start' => '06:00',
            'check_in_end' => '09:00',
            'check_out_start' => '16:00',
            'check_out_end' => '18:00',
            'is_active' => true,
            'created_by' => 1,
            'notes' => 'Sesi absensi reguler global',
        ]);
    }
}
