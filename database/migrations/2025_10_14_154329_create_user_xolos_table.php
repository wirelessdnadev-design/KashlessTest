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
        Schema::create('user_xolos', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->foreignId('user_id')->constrained('users');
            $t->foreignUlid('role_id')->constrained('roles');
            $t->foreignUlid('complex_id')->constrained('complexes');
            $t->foreignUlid('business_unit_id')->nullable()->constrained('business_units');
            $t->foreignUlid('concession_id')->nullable()->constrained('concessions');
            $t->string('phone',12)->nullable();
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
        Schema::dropIfExists('user_xolos');
    }
};
