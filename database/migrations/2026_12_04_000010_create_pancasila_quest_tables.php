<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quest_areas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->unsignedTinyInteger('area_order');
            $table->string('biome', 40);
            $table->text('description');
            $table->unsignedTinyInteger('required_relics')->default(0);
            $table->unsignedInteger('spawn_x')->default(6);
            $table->unsignedInteger('spawn_y')->default(6);
            $table->json('bounds');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quest_npcs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('quest_areas')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('role_title');
            $table->string('sprite_key', 40);
            $table->unsignedInteger('tile_x');
            $table->unsignedInteger('tile_y');
            $table->string('facing', 16)->default('down');
            $table->json('dialogues');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quest_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('item_type', 30);
            $table->string('icon_key', 40);
            $table->text('description');
            $table->foreignId('area_id')->nullable()->constrained('quest_areas')->nullOnDelete();
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('quest_missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('quest_areas')->cascadeOnDelete();
            $table->foreignId('npc_id')->nullable()->constrained('quest_npcs')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('quest_type', 24);
            $table->string('objective_text');
            $table->text('description');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->unsignedInteger('xp_reward')->default(25);
            $table->unsignedInteger('coin_reward')->default(15);
            $table->unsignedInteger('score_reward')->default(100);
            $table->string('reward_item_slug')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quest_puzzles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('quest_missions')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('quest_areas')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('puzzle_type', 32);
            $table->text('prompt');
            $table->json('payload');
            $table->json('answer_key');
            $table->text('explanation');
            $table->unsignedInteger('xp_reward')->default(30);
            $table->unsignedInteger('score_reward')->default(120);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('quest_player_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('current_area_slug')->default('desa-dasar-negara');
            $table->decimal('player_x', 8, 2)->default(160);
            $table->decimal('player_y', 8, 2)->default(192);
            $table->string('facing', 16)->default('down');
            $table->unsignedTinyInteger('hearts')->default(3);
            $table->unsignedTinyInteger('max_hearts')->default(3);
            $table->unsignedInteger('quest_score')->default(0);
            $table->unsignedInteger('quest_xp')->default(0);
            $table->boolean('gate_unlocked')->default(false);
            $table->boolean('boss_defeated')->default(false);
            $table->unsignedTinyInteger('boss_hp')->default(3);
            $table->unsignedTinyInteger('boss_stage')->default(0);
            $table->json('completed_missions')->nullable();
            $table->json('completed_puzzles')->nullable();
            $table->json('talked_npcs')->nullable();
            $table->json('dialogue_history')->nullable();
            $table->json('discovered_areas')->nullable();
            $table->unsignedInteger('play_seconds')->default(0);
            $table->timestamp('last_saved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quest_player_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('quest_items')->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamp('acquired_at');
            $table->timestamps();

            $table->unique(['user_id', 'item_id'], 'quest_player_inv_user_item_unique');
        });

        Schema::create('quest_achievements', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('description');
            $table->string('icon_key', 40);
            $table->unsignedInteger('xp_reward')->default(40);
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('quest_player_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained('quest_achievements')->cascadeOnDelete();
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique(['user_id', 'achievement_id'], 'quest_player_ach_user_ach_unique');
        });

        Schema::create('quest_game_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->unsignedTinyInteger('relics_collected')->default(0);
            $table->unsignedTinyInteger('puzzles_solved')->default(0);
            $table->boolean('boss_defeated')->default(false);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->string('status', 24)->default('active');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quest_game_sessions');
        Schema::dropIfExists('quest_player_achievements');
        Schema::dropIfExists('quest_achievements');
        Schema::dropIfExists('quest_player_inventory');
        Schema::dropIfExists('quest_player_progress');
        Schema::dropIfExists('quest_puzzles');
        Schema::dropIfExists('quest_missions');
        Schema::dropIfExists('quest_items');
        Schema::dropIfExists('quest_npcs');
        Schema::dropIfExists('quest_areas');
    }
};
