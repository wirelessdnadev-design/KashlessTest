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
        Schema::create('business_units', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->foreignUlid('complex_id')->constrained('complexes');
            $t->foreignUlid('business_type_id')->nullable()->constrained('business_types');
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('logo_url')->nullable();
            $t->string('store_number')->nullable();
            $t->string('phone', 24)->nullable();
            $t->string('email')->nullable();
            $t->boolean('is_active')->default(true);
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('updated_by')->constrained('users');
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_units');
    }
};
