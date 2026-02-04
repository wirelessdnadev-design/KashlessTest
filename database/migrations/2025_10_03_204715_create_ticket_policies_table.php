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
        Schema::create('ticket_policies', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('code', 32)->unique();
            $t->string('content');
            $t->foreignUlid('business_unit_id')->nullable()->constrained('business_units');
            $t->foreignUlid('concession_id')->nullable()->constrained('concessions');
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('updated_by')->constrained('users');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['concession_id','content']);
            $t->unique(['business_unit_id', 'content']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_policies');
    }
};
