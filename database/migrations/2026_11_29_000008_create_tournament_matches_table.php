<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournament_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->string('bracket')->default('upper');
            $table->unsignedInteger('round');
            $table->unsignedInteger('match_number');
            $table->foreignId('team1_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('team2_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('winner_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('loser_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('next_winner_match_id')->nullable()->constrained('tournament_matches')->nullOnDelete();
            $table->unsignedTinyInteger('next_winner_slot')->nullable();
            $table->foreignId('next_loser_match_id')->nullable()->constrained('tournament_matches')->nullOnDelete();
            $table->unsignedTinyInteger('next_loser_slot')->nullable();
            $table->string('room_id')->nullable();
            $table->string('room_password')->nullable();
            $table->string('status')->default('scheduled');
            $table->timestamp('played_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_matches');
    }
};
