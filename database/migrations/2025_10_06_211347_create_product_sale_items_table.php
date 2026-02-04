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
        Schema::create('product_sale_items', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('sale_id')->constrained('product_sales');
            $t->foreignUlid('product_id')->constrained('products');
            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 12, 2);
            $t->decimal('line_subtotal', 12, 2);
            $t->decimal('line_tax', 12, 2);
            $t->decimal('line_total', 12, 2);
            $t->timestamps();
            $t->index(['product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_sale_items');
    }
};
