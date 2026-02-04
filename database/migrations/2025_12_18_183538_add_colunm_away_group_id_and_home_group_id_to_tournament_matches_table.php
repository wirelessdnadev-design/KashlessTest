<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournament_matches', function (Blueprint $table) {
            $table->foreignUlid('home_group_id')
                ->nullable()
                ->after('home_team_id')
                ->constrained('groups')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignUlid('away_group_id')
                ->nullable()
                ->after('away_team_id')
                ->constrained('groups')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tournament_matches', function (Blueprint $table) {
            $table->dropForeign(['home_group_id']);
            $table->dropForeign(['away_group_id']);
            $table->dropColumn(['home_group_id', 'away_group_id']);
        });
    }
};
