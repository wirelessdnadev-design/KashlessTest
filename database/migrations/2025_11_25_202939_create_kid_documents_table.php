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
        Schema::create('kid_documents', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('kid_id')->constrained('kids');
            $table->string('birth_certificate_url');
            $table->string('curp_or_school_id_url');
            $table->string('photos_url');
            $table->string('medical_certificate_url');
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
        Schema::dropIfExists('kid_documents');
    }
};
