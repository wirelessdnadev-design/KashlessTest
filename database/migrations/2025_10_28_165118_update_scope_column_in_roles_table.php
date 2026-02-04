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
        Schema::table('roles', function (Blueprint $t) {
            if (Schema::hasColumn('roles', 'scope_limited')) {
                $t->dropColumn('scope_limited');
            }
            $t->string('scope_level')->default('none')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles', function (Blueprint $t) {
            $t->dropColumn('scope_level');
            $t->boolean('scope_limited')->default(false)->after('name');
        });
    }
};
