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
        Schema::table('products', function (Blueprint $t) {
            $t->string('sku', 64)->nullable()->unique()->after('id');
            $t->dropUnique(['slug']);
            $t->unique(['slug', 'concession_id'], 'products_slug_concession_unique');
            $t->unique(['name', 'concession_id'], 'products_name_concession_unique');
            $t->unique(['upc', 'concession_id'], 'products_upc_concession_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $t) {
        $t->dropUnique('products_slug_concession_unique');
        $t->dropUnique('products_name_concession_unique');
        $t->dropUnique('products_upc_concession_unique');
        $t->unique('slug');
        $t->dropColumn('sku');
        });
    }
};
