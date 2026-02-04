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
        Schema::create('team_fines', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('tournament_match_id')->constrained('tournament_matches')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('team_id')->constrained('teams')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['PENDIENTE', 'PAGADO'])->default('PENDIENTE');
            $table->foreignUlid('service_sale_id')->nullable()->constrained('service_sales')->cascadeOnUpdate()->restrictOnDelete();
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
        Schema::dropIfExists('team_fines');
    }
};
