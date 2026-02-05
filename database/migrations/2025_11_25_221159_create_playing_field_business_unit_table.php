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
        Schema::create('playing_field_business_unit', function (Blueprint $table) {
            $table->foreignUlid('playing_field_id')->constrained('playing_fields');
            $table->foreignUlid('business_unit_id')->constrained('business_units');
            $table->timestamps();
            $table->unique(['playing_field_id', 'business_unit_id'], 'ordering_unique_columns');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playing_field_business_unit');
    }
};
