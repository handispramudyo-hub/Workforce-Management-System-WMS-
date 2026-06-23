<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('shift_type', 20)->default('regular');
            $table->boolean('is_published')->default(false);
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'date'], 'unique_user_shift_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
