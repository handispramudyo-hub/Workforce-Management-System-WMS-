<?php

namespace Database\Seeders;

use App\Models\BranchShiftRequirement;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchShiftRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $requirements = [
            ['day_type' => 'weekday', 'shift_name' => 'Pagi', 'start_time' => '08:00', 'end_time' => '15:00', 'min_kasir' => 2, 'min_dapur' => 2, 'min_total' => 4],
            ['day_type' => 'weekday', 'shift_name' => 'Siang', 'start_time' => '14:00', 'end_time' => '21:00', 'min_kasir' => 2, 'min_dapur' => 2, 'min_total' => 4],
            ['day_type' => 'weekend', 'shift_name' => 'Pagi', 'start_time' => '08:00', 'end_time' => '15:00', 'min_kasir' => 3, 'min_dapur' => 3, 'min_total' => 6],
            ['day_type' => 'weekend', 'shift_name' => 'Siang', 'start_time' => '14:00', 'end_time' => '21:00', 'min_kasir' => 3, 'min_dapur' => 3, 'min_total' => 6],
            ['day_type' => 'holiday', 'shift_name' => 'Pagi', 'start_time' => '09:00', 'end_time' => '16:00', 'min_kasir' => 3, 'min_dapur' => 3, 'min_total' => 6],
            ['day_type' => 'holiday', 'shift_name' => 'Siang', 'start_time' => '15:00', 'end_time' => '22:00', 'min_kasir' => 3, 'min_dapur' => 3, 'min_total' => 6],
        ];

        foreach ($branches as $branch) {
            foreach ($requirements as $req) {
                BranchShiftRequirement::create(array_merge($req, ['branch_id' => $branch->id]));
            }
        }
    }
}
