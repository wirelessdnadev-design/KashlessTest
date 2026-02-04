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
        Schema::create('students_monthlies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('kid_id')->constrained('kids')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignUlid('group_id')->constrained('groups')->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('period', 7);
            $table->enum('status', ['PENDIENTE', 'PAGADO', 'VENCIDA'])->default('PENDIENTE');
            $table->date('expires_at');
            $table->dateTime('paid_at')->nullable();
            $table->foreignUlid('service_sale_id')->nullable()->constrained('service_sales')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students_monthlies');
    }
};
