<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('category', 80);
            $table->text('description');
            $table->string('difficulty', 30)->default('sedang');
            $table->unsignedInteger('xp_reward')->default(50);
            $table->unsignedInteger('coin_reward')->default(20);
            $table->boolean('is_active')->default(true);
            $table->json('config')->nullable();
            $table->timestamps();
        });

        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('mode', 60)->nullable();
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('max_score')->default(100);
            $table->boolean('is_won')->default(false);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->json('details')->nullable();
            $table->timestamp('played_at')->useCurrent();
            $table->timestamps();
            $table->index(['game_id', 'user_id', 'played_at']);
        });

        Schema::create('class_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained('chapters')->nullOnDelete();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('time_limit_seconds')->nullable();
            $table->timestamps();
            $table->unique(['class_id', 'game_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_games');
        Schema::dropIfExists('game_sessions');
        Schema::dropIfExists('games');
    }
};
