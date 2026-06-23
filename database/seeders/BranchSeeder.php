<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'OTI Semarang Banyumanik', 'code' => 'OTI-SMG-BMN', 'latitude' => -6.9903, 'longitude' => 110.4218, 'address' => 'Jl. Soekarno Hatta No. 1, Semarang'],
            ['name' => 'OTI Semarang Pandanaran', 'code' => 'OTI-SMG-PND', 'latitude' => -6.9667, 'longitude' => 110.4196, 'address' => 'Jl. Pandanaran No. 50, Semarang'],
            ['name' => 'OTI Kudus', 'code' => 'OTI-KDS', 'latitude' => -6.8030, 'longitude' => 110.8397, 'address' => 'Jl. Menara Kudus No. 10, Kudus'],
            ['name' => 'OTI Pati', 'code' => 'OTI-PTI', 'latitude' => -6.7524, 'longitude' => 111.0383, 'address' => 'Jl. Raya Pati No. 88, Pati'],
            ['name' => 'OTI Demak', 'code' => 'OTI-DMK', 'latitude' => -6.8936, 'longitude' => 110.6396, 'address' => 'Jl. Sultan Fatah No. 22, Demak'],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
