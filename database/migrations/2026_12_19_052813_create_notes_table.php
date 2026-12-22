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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('parent_note_id')->nullable()->constrained('notes')->nullOnDelete();
            $table->string('title', 200);
            $table->string('icon_emoji', 16)->default('📝');
            $table->longText('content_markdown')->nullable();
            $table->string('template_type', 40)->default('blank');
            $table->string('tags', 255)->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_archived')->default(false);
            $table->dateTime('last_opened_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_archived', 'updated_at']);
            $table->index(['user_id', 'last_opened_at']);
            $table->index(['user_id', 'course_id']);
            $table->index(['user_id', 'is_pinned']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};