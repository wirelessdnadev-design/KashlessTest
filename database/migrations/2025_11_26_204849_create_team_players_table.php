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
        Schema::create('team_players', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('player_cix_id')->nullable()->constrained('kids')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('player_fut_id')->nullable()->constrained('customers')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
            $table->unique(['team_id', 'player_cix_id']);
            $table->unique(['team_id', 'player_fut_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_players');
    }
};
