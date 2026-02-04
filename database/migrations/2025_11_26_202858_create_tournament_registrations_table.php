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
        Schema::create('tournament_registrations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('tournament_id')->constrained('tournaments')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('registration_date');
            $table->foreignUlid('service_sale_id')->nullable()->constrained('service_sales')->cascadeOnUpdate()->restrictOnDelete();
            $table->tinyInteger('fixed_weekday')->nullable();
            $table->time('fixed_time')->nullable();
            $table->boolean('had_rest')->default(false);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->timestamps();
            $table->unique(['tournament_id', 'team_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_registrations');
    }
};
