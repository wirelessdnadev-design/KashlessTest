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
        Schema::create('tournaments', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name',100);
            $table->foreignUlid('customer_id')->nullable()->constrained('customers')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('category_id')->nullable()->constrained('sports_categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('business_unit_id')->constrained('business_units')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('service_sale_id')->nullable()->constrained('service_sales')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('type', ['INTERNO', 'EXTERNO']);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['ACTIVO', 'FINALIZADO', 'CANCELADO', 'PENDIENTE'])->default('PENDIENTE');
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
        Schema::dropIfExists('tournaments');
    }
};
