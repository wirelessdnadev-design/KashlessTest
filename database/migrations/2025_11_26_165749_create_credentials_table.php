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
        Schema::create('credentials', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('kid_id')->nullable()->constrained('kids')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('customer_id')->nullable()->constrained('customers')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->year('year');
            $table->enum('status', ['PENDIENTE', 'PAGADO'])->default('PENDIENTE');
            $table->date('expires_at')->nullable();
            $table->date('paid_at')->nullable();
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
        Schema::dropIfExists('credentials');
    }
};
