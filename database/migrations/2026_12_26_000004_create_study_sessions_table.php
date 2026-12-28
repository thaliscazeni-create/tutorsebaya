<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Diberi nama study_sessions karena tabel "sessions" sudah dipakai Laravel
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tutor_course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->nullOnDelete();
            // Disalin dari jadwal, supaya riwayat tidak berubah saat jadwal diedit
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('mode', 10);
            $table->string('location');
            $table->string('topic', 150);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->string('reason')->nullable();
            $table->string('material_path')->nullable();
            $table->string('material_name')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['tutor_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
