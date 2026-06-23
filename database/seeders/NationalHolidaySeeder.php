<?php

namespace Database\Seeders;

use App\Models\NationalHoliday;
use Illuminate\Database\Seeder;

class NationalHolidaySeeder extends Seeder
{
    public function run(): void
    {
        $holidays = [
            ['date' => '2025-01-01', 'name' => 'Tahun Baru 2025'],
            ['date' => '2025-01-29', 'name' => 'Tahun Baru Imlek 2576 Kongzili'],
            ['date' => '2025-03-29', 'name' => 'Hari Suci Nyepi Tahun Saka 1947'],
            ['date' => '2025-03-31', 'name' => 'Hari Raya Idul Fitri 1446 H'],
            ['date' => '2025-04-01', 'name' => 'Hari Raya Idul Fitri 1446 H (Hari Ke-2)'],
            ['date' => '2025-04-18', 'name' => 'Wafatnya Isa Al Masih'],
            ['date' => '2025-05-01', 'name' => 'Hari Buruh Internasional'],
            ['date' => '2025-05-05', 'name' => 'Hari Raya Waisak 2569 BE'],
            ['date' => '2025-05-29', 'name' => 'Kenaikan Isa Al Masih'],
            ['date' => '2025-06-01', 'name' => 'Hari Lahir Pancasila'],
            ['date' => '2025-06-07', 'name' => 'Hari Raya Idul Adha 1446 H'],
            ['date' => '2025-06-27', 'name' => 'Tahun Baru Islam 1447 H'],
            ['date' => '2025-07-06', 'name' => 'Maulid Nabi Muhammad SAW'],
            ['date' => '2025-08-17', 'name' => 'Hari Kemerdekaan RI ke-80'],
            ['date' => '2025-12-25', 'name' => 'Hari Raya Natal'],
        ];

        foreach ($holidays as $holiday) {
            NationalHoliday::create([
                'date' => $holiday['date'],
                'name' => $holiday['name'],
                'is_national' => true,
            ]);
        }
    }
}
