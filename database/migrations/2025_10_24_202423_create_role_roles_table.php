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
        Schema::create('role_roles', function (Blueprint $t) {
            $t->foreignUlid('role_id')->constrained('roles');
            $t->foreignUlid('child_role_id')->constrained('roles');
            $t->timestamps();
            $t->unique(['role_id', 'child_role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_roles');
    }
};
