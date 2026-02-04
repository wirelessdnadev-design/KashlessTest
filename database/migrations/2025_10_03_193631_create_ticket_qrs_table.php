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
        Schema::create('ticket_qrs', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('url');
            $t->foreignUlid('business_unit_id')->nullable()->constrained('business_units');
            $t->foreignUlid('concession_id')->nullable()->constrained('concessions');
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('updated_by')->constrained('users');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['concession_id','name']);
            $t->unique(['business_unit_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_qrs');
    }
};
