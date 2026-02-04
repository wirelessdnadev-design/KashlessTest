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
        Schema::create('product_categories', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('description')->nullable();
            $t->string('image_url')->nullable();
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('updated_by')->constrained('users');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
