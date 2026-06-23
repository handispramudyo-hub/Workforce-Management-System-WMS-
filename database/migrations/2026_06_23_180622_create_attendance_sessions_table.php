<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->time('check_in_start')->comment('Jam mulai check-in');
            $table->time('check_in_end')->comment('Jam batas akhir check-in');
            $table->time('check_out_start')->comment('Jam mulai check-out');
            $table->time('check_out_end')->comment('Jam batas akhir check-out');
            $table->boolean('is_active')->default(true)->comment('Status sesi aktif/tidak');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
