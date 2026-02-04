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
        Schema::create('service_sales', function (Blueprint $t) {
            $t-> ulid('id')->primary();
            $t-> string('code', 32)->unique();
            $t-> integer('number_sale');
            $t-> foreignUlid('business_unit_id')->constrained('business_units');
            $t-> foreignId('seller_id')->constrained('users');
            $t-> foreignUlid('device_id')->constrained('devices');
            $t-> integer('quantity_sold');
            $t-> decimal('price',12,2);
            $t-> decimal('subtotal',12,2);
            $t-> decimal('tax',12,2);
            $t-> decimal('total',12,2);
            $t-> decimal('tip',12,2)->nullable();
            $t-> foreignUlid('discount_id')->constrained('discounts');
            $t->enum('discount_type', ['percent','amount'])->nullable();
            $t->decimal('discount_percent', 5, 2)->nullable();
            $t->decimal('discount_amount', 12, 2)->nullable();
            $t->decimal('tax_rate_snapshot', 5, 2);
            $t->dateTime('occurred_at');
            $t-> timestamps();
            $t->index(['business_unit_id','occurred_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_sales');
    }
};
