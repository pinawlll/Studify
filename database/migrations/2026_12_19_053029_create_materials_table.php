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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->enum('type', ['file', 'link']);
            $table->enum('material_category', ['slide', 'modul', 'jurnal', 'video', 'referensi', 'lainnya'])->default('modul');
            $table->string('original_filename', 255)->nullable();
            $table->string('storage_disk', 30)->default('local');
            $table->string('file_path', 255)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->bigInteger('file_size_bytes')->nullable();
            $table->string('external_url', 500)->nullable();
            $table->string('tags', 255)->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'course_id', 'type']);
            $table->index(['user_id', 'material_category']);
            $table->index(['user_id', 'is_pinned']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};