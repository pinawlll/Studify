<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('title', 180);
            $table->enum('category', ['kuliah', 'ujian', 'proyek', 'kegiatan_kemahasiswaan']);
            $table->enum('schedule_type', ['recurring', 'one_time']);
            $table->unsignedTinyInteger('day_of_week')->nullable(); // 1=Senin..7=Minggu
            $table->date('event_date')->nullable(); // wajib untuk one_time
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location', 150)->nullable();
            $table->string('notes_short', 300)->nullable();
            $table->string('color_tag', 20)->default('teal');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'schedule_type', 'day_of_week']);
            $table->index(['user_id', 'event_date']);
            $table->index(['user_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};