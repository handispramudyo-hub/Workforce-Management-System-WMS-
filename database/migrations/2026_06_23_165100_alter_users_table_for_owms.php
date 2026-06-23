<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->enum('role', ['karyawan', 'kepala_cabang', 'hrd'])->default('karyawan')->after('phone');
            $table->enum('position', ['kasir', 'dapur', 'supervisor', 'manager'])->default('kasir')->after('role');
            $table->foreignId('branch_id')->nullable()->after('position')->constrained('branches')->nullOnDelete();
            $table->integer('leave_balance')->default(12)->after('branch_id');
            $table->integer('performance_score')->default(100)->after('leave_balance');
            $table->date('join_date')->nullable()->after('performance_score');
            $table->boolean('is_active')->default(true)->after('join_date');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn([
                'employee_id', 'phone', 'role', 'position', 'branch_id',
                'leave_balance', 'performance_score', 'join_date', 'is_active'
            ]);
        });
    }
};
