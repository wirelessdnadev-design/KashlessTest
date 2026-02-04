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
        Schema::create('tournament_matches', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('tournament_id')->constrained('tournaments')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('home_team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('away_team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('playing_field_id')->constrained('playing_fields')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('matchday');
            $table->string('group')->nullable();
            $table->string('phase');
            $table->dateTime('scheduled_at');
            $table->unsignedInteger('home_score')->nullable();
            $table->unsignedInteger('away_score')->nullable();
            $table->unsignedInteger('home_penalties')->nullable();
            $table->unsignedInteger('away_penalties')->nullable();
            $table->enum('status', ['ACTIVO', 'FINALIZADO', 'CANCELADO'])->default('ACTIVO');
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_matches');
    }
};
