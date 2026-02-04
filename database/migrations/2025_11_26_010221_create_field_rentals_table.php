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
        Schema::create('field_rentals', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('customer_id')->constrained('customers')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('playing_field_id')->nullable()->constrained('playing_fields')->cascadeOnUpdate()->restrictOnDelete();
            $table->date('date')->nullable();
            $table->time('start_time', precision: 0)->nullable();
            $table->time('end_time', precision: 0)->nullable();
            $table->foreignUlid('service_sale_id')->nullable()->constrained('service_sales')->cascadeOnUpdate()->restrictOnDelete();
            $table->enum('status', ['PROGRAMADO', 'COMPLETADO', 'CANCELADO', 'PENDIENTE'])->default('PENDIENTE');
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
        Schema::dropIfExists('field_rentals');
    }
};
