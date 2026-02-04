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
        Schema::create('kids_medical_info', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('kid_id')->constrained('kids');
            $table->boolean('bone_injury')->default(false);
            $table->string('bone_injury_detail', 255)->nullable();
            $table->boolean('muscle_injury')->default(false);
            $table->string('muscle_injury_detail', 255)->nullable();
            $table->boolean('has_allergy')->default(false);
            $table->string('allergy_detail', 255)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->unsignedSmallInteger('height_cm');
            $table->decimal('weight_kg', 5, 2);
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
        Schema::dropIfExists('kids_medical_info');
    }
};
