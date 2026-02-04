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
        Schema::create('notification_campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('campaign_id')->constrained('notification_campaigns')->onDelete('cascade');
            $table->string('recipient_type');
            $table->string('recipient_id');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('name');
            $table->json('metadata')->nullable();
            $table->string('status')->default('PENDING');
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_campaign_recipients');
    }
};
