<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_configurations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('key')->unique()->comment('Clave única predefinida');
            $table->string('label')->comment('Etiqueta descriptiva');
            $table->string('type')->comment('service, logo, text, etc.');
            $table->string('value')->nullable()->comment('ULID del servicio o valor');
            $table->text('description')->nullable()->comment('Descripción para el usuario');
            $table->string('group')->comment('Grupo de configuración');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_configurations');
    }
};
