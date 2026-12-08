<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('level_number')->unique();
            $table->string('name', 80);
            $table->unsignedInteger('min_xp')->default(0);
            $table->timestamps();
        });

        Schema::create('student_xp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('total_xp')->default(0);
            $table->foreignId('current_level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->timestamps();
            $table->index('total_xp');
        });

        Schema::create('xp_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->integer('amount');
            $table->string('source_type', 60);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('idempotency_key', 160)->nullable()->unique();
            $table->string('description', 200);
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('student_coins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('balance')->default(0);
            $table->timestamps();
        });

        Schema::create('coin_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->integer('amount');
            $table->string('source_type', 60);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('idempotency_key', 160)->nullable()->unique();
            $table->string('description', 200);
            $table->timestamps();
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('name', 100);
            $table->string('description', 255);
            $table->string('rule_type', 60);
            $table->unsignedInteger('rule_threshold')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('student_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained('badges')->cascadeOnDelete();
            $table->timestamp('awarded_at')->useCurrent();
            $table->timestamps();
            $table->unique(['user_id', 'badge_id']);
        });

        Schema::create('challenge_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('description', 255)->nullable();
            $table->string('period_type', 20)->default('daily');
            $table->string('action_type', 60);
            $table->unsignedInteger('target_count')->default(1);
            $table->unsignedInteger('xp_reward')->default(100);
            $table->unsignedInteger('coin_reward')->default(20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('student_challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('challenge_template_id')->constrained('challenge_templates')->cascadeOnDelete();
            $table->string('period_key', 20);
            $table->unsignedInteger('current_count')->default(0);
            $table->unsignedInteger('target_count')->default(1);
            $table->string('status', 20)->default('in_progress');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'challenge_template_id', 'period_key'], 'student_challenges_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_challenges');
        Schema::dropIfExists('challenge_templates');
        Schema::dropIfExists('student_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('coin_transactions');
        Schema::dropIfExists('student_coins');
        Schema::dropIfExists('xp_transactions');
        Schema::dropIfExists('student_xp');
        Schema::dropIfExists('levels');
    }
};
