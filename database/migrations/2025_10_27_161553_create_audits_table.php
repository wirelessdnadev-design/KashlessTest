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
        Schema::create('audits', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignId('user_id')->constrained('users');
            $t->string('action');
            $t->string('register_id','36')->nullable();
            $t->boolean('success')->default(true);
            $t->json('before_json')->nullable();
            $t->json('after_json')->nullable();
            $t->string('error_message')->nullable();
            $t->string('ip');
            $t->string('user_agent');
            $t->foreignUlid('device_id')->nullable()->constrained('devices');
            $t->dateTime('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
