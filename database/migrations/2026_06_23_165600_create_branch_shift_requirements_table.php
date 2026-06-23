<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_shift_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('day_type', 20);
            $table->string('shift_name', 50);
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('min_kasir')->default(1);
            $table->integer('min_dapur')->default(1);
            $table->integer('min_total')->default(2);
            $table->timestamps();
            $table->unique(['branch_id', 'day_type', 'shift_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_shift_requirements');
    }
};
