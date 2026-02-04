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
        Schema::create('discounts', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->string('name');
            $t->string('slug')->unique();
            $t->foreignUlid('business_id')->nullable()->constrained('business_units');
            $t->foreignUlid('concession_id')->nullable()->constrained('concessions');
            $t->decimal('amount', 10, 2)->nullable();
            $t->decimal('percent', 5, 2)->nullable();
            $t->date('valid_from');
            $t->date('valid_to');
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
        Schema::dropIfExists('discounts');
    }
};
