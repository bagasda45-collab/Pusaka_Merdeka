<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detective_cases', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('level_number')->unique();
            $table->string('slug', 100)->unique();
            $table->string('title', 160);
            $table->string('pancasila_value', 100);
            $table->string('difficulty', 30)->default('Mudah');
            $table->text('opening_story');
            $table->text('problem_description');
            $table->string('location_name', 120);
            $table->string('location_theme', 40)->default('meeting_room');
            $table->unsignedInteger('xp_reward')->default(60);
            $table->unsignedInteger('coin_reward')->default(25);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('detective_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('name', 120);
            $table->string('object_type', 40)->default('notebook');
            $table->string('description', 255);
            $table->text('detail_clue');
            $table->unsignedInteger('pos_x')->default(120);
            $table->unsignedInteger('pos_y')->default(140);
            $table->boolean('is_relevant')->default(true);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
            $table->unique(['case_id', 'code']);
        });

        Schema::create('detective_witnesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('role_title', 100);
            $table->string('bio', 255);
            $table->string('avatar_color', 20)->default('#7F1D1D');
            $table->text('opening_dialogue');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('detective_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('witness_id')->constrained('detective_witnesses')->cascadeOnDelete();
            $table->string('question_text', 255);
            $table->text('answer_text');
            $table->string('required_evidence_code', 40)->nullable();
            $table->boolean('is_relevant')->default(true);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('detective_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->foreignId('witness_id')->nullable()->constrained('detective_witnesses')->nullOnDelete();
            $table->text('statement_text');
            $table->foreignId('expected_evidence_id')->constrained('detective_evidence')->cascadeOnDelete();
            $table->string('relation_type', 30)->default('contradicts');
            $table->text('feedback_correct');
            $table->text('feedback_wrong');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('detective_verdicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->text('conclusion_text');
            $table->text('action_text');
            $table->boolean('is_correct')->default(false);
            $table->text('explanation');
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('detective_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->string('current_stage', 30)->default('scene');
            $table->json('found_evidence_ids')->nullable();
            $table->json('asked_question_ids')->nullable();
            $table->json('solved_analysis_ids')->nullable();
            $table->foreignId('selected_verdict_id')->nullable()->constrained('detective_verdicts')->nullOnDelete();
            $table->integer('trust')->default(50);
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('analysis_correct_count')->default(0);
            $table->unsignedInteger('analysis_total_attempts')->default(0);
            $table->unsignedTinyInteger('stars')->default(0);
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'case_id']);
        });

        Schema::create('detective_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('detective_cases')->cascadeOnDelete();
            $table->boolean('is_completed')->default(false);
            $table->unsignedInteger('best_score')->default(0);
            $table->unsignedTinyInteger('best_stars')->default(0);
            $table->unsignedInteger('best_trust')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'case_id']);
        });

        Schema::create('detective_achievements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('name', 100);
            $table->string('description', 255);
            $table->timestamps();
        });

        Schema::create('detective_player_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained('detective_achievements')->cascadeOnDelete();
            $table->timestamp('awarded_at')->useCurrent();
            $table->timestamps();
            $table->unique(['user_id', 'achievement_id'], 'detective_player_ach_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detective_player_achievements');
        Schema::dropIfExists('detective_achievements');
        Schema::dropIfExists('detective_progress');
        Schema::dropIfExists('detective_sessions');
        Schema::dropIfExists('detective_verdicts');
        Schema::dropIfExists('detective_analyses');
        Schema::dropIfExists('detective_questions');
        Schema::dropIfExists('detective_witnesses');
        Schema::dropIfExists('detective_evidence');
        Schema::dropIfExists('detective_cases');
    }
};
