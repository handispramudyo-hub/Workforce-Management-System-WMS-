<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // HRD Pusat
        User::create([
            'name' => 'Admin HRD Pusat',
            'email' => 'hrd@otifriedchicken.com',
            'password' => Hash::make('password123'),
            'employee_id' => 'EMP-001',
            'phone' => '081234567890',
            'role' => 'hrd',
            'position' => 'manager',
            'leave_balance' => 12,
            'performance_score' => 100,
            'join_date' => '2020-01-01',
            'is_active' => true,
        ]);

        // Kepala Cabang Banyumanik
        $branchBmn = Branch::where('code', 'OTI-SMG-BMN')->first();
        User::create([
            'name' => 'Budi Santoso - Kacab Banyumanik',
            'email' => 'kacab.bmn@otifriedchicken.com',
            'password' => Hash::make('password123'),
            'branch_id' => $branchBmn->id,
            'employee_id' => 'EMP-002',
            'phone' => '081234567891',
            'role' => 'kepala_cabang',
            'position' => 'supervisor',
            'leave_balance' => 12,
            'performance_score' => 95,
            'join_date' => '2022-03-15',
            'is_active' => true,
        ]);

        // Kepala Cabang Kudus
        $branchKds = Branch::where('code', 'OTI-KDS')->first();
        User::create([
            'name' => 'Ahmad Fauzi - Kacab Kudus',
            'email' => 'kacab.kds@otifriedchicken.com',
            'password' => Hash::make('password123'),
            'branch_id' => $branchKds->id,
            'employee_id' => 'EMP-003',
            'phone' => '081234567892',
            'role' => 'kepala_cabang',
            'position' => 'supervisor',
            'leave_balance' => 12,
            'performance_score' => 88,
            'join_date' => '2022-06-01',
            'is_active' => true,
        ]);

        // Karyawan Kasir Banyumanik
        $karyawan = [
            ['name' => 'Rina Wati', 'position' => 'kasir', 'employee_id' => 'EMP-010', 'phone' => '0812345678910'],
            ['name' => 'Dina Lestari', 'position' => 'kasir', 'employee_id' => 'EMP-011', 'phone' => '0812345678911'],
            ['name' => 'Siti Aminah', 'position' => 'kasir', 'employee_id' => 'EMP-012', 'phone' => '0812345678912'],
            ['name' => 'Andi Prasetyo', 'position' => 'dapur', 'employee_id' => 'EMP-013', 'phone' => '0812345678913'],
            ['name' => 'Rudi Hartono', 'position' => 'dapur', 'employee_id' => 'EMP-014', 'phone' => '0812345678914'],
            ['name' => 'Maya Sari', 'position' => 'dapur', 'employee_id' => 'EMP-015', 'phone' => '0812345678915'],
        ];

        foreach ($karyawan as $k) {
            User::create([
                'name' => $k['name'],
                'email' => strtolower(str_replace(' ', '.', $k['name'])) . '@oti.com',
                'password' => Hash::make('password123'),
                'branch_id' => $branchBmn->id,
                'employee_id' => $k['employee_id'],
                'phone' => $k['phone'],
                'role' => 'karyawan',
                'position' => $k['position'],
                'leave_balance' => 12,
                'performance_score' => 100,
                'join_date' => '2023-01-15',
                'is_active' => true,
            ]);
        }

        // Karyawan Kudus
        $karyawanKds = [
            ['name' => 'Eko Prasetya', 'position' => 'kasir', 'employee_id' => 'EMP-020', 'phone' => '0812345678920'],
            ['name' => 'Fitri Handayani', 'position' => 'kasir', 'employee_id' => 'EMP-021', 'phone' => '0812345678921'],
            ['name' => 'Joko Widodo', 'position' => 'dapur', 'employee_id' => 'EMP-022', 'phone' => '0812345678922'],
            ['name' => 'Lina Marlina', 'position' => 'dapur', 'employee_id' => 'EMP-023', 'phone' => '0812345678923'],
        ];

        foreach ($karyawanKds as $k) {
            User::create([
                'name' => $k['name'],
                'email' => strtolower(str_replace(' ', '.', $k['name'])) . '@oti.com',
                'password' => Hash::make('password123'),
                'branch_id' => $branchKds->id,
                'employee_id' => $k['employee_id'],
                'phone' => $k['phone'],
                'role' => 'karyawan',
                'position' => $k['position'],
                'leave_balance' => 12,
                'performance_score' => 100,
                'join_date' => '2023-03-01',
                'is_active' => true,
            ]);
        }
    }
}
