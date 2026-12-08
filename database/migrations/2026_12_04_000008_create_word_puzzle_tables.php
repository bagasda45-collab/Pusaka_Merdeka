<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('word_levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('level_number')->unique();
            $table->string('name', 80);
            $table->string('difficulty', 30);
            $table->unsignedInteger('duration_seconds')->default(45);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('word_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained('word_levels')->cascadeOnDelete();
            $table->string('word', 40);
            $table->string('clue', 255);
            $table->text('explanation')->nullable();
            $table->string('difficulty', 30)->default('mudah');
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['level_id', 'is_active', 'sort_order']);
        });

        Schema::create('word_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('word_levels')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('word_questions')->cascadeOnDelete();
            $table->string('submitted_answer', 60);
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'level_id']);
        });

        Schema::create('word_level_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('word_levels')->cascadeOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->unsignedInteger('best_score')->default(0);
            $table->unsignedTinyInteger('stars')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('word_level_progress');
        Schema::dropIfExists('word_attempts');
        Schema::dropIfExists('word_questions');
        Schema::dropIfExists('word_levels');
    }
};
