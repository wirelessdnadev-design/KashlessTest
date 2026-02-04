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
        Schema::create('kids', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('customer_id')->constrained('customers');
            $table->string('full_name', 100);
            $table->string('birth_place', 150);
            $table->date('birth_date');
            $table->integer('age');
            $table->enum('gender', ['F', 'M']);
            $table->foreignUlid('group')->nullable()->constrained('groups');
            $table->foreignUlid('business_unit_id')->constrained('business_units');
            $table->enum('relationship', ['MADRE', 'PADRE','MAESTRO']);
            $table->string('emergency_phone', 12);
            $table->enum('type', ['ALUMNO', 'JUGADOR']);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kids');
    }
};
