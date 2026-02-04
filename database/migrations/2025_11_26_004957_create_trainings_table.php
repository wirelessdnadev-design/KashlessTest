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
        Schema::create('trainings', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('group_id')->constrained('groups');
            $table->date('training_date');
            $table->time('start_time', precision: 0);
            $table->time('end_time', precision: 0);
            $table->foreignUlid('playing_field_id')->constrained('playing_fields');
            $table->enum('status', ['PROGRAMADO', 'COMPLETADO', 'CANCELADO'])->default('PROGRAMADO');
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
        Schema::dropIfExists('trainings');
    }
};
