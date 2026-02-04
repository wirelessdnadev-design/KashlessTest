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
        Schema::create('products', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->string('upc',12);
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('description')->nullable();
            $t->string('image_url')->nullable();
            $t->decimal('cost', 10, 2);
            $t->decimal('sale_price', 10, 2);
            $t->foreignUlid('category_id')->constrained('product_categories');
            $t->foreignUlid('concession_id')->constrained('concessions');
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('updated_by')->constrained('users');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['category_id','is_active','concession_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
