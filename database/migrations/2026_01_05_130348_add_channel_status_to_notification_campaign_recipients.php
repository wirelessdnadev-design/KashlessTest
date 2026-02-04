<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notification_campaign_recipients', function (Blueprint $table) {
            $table->string('email_status')->nullable()->after('status'); // SENT, FAILED, SKIPPED
            $table->string('sms_status')->nullable()->after('email_status');
            $table->string('whatsapp_status')->nullable()->after('sms_status');

            $table->timestamp('email_sent_at')->nullable()->after('whatsapp_status');
            $table->timestamp('sms_sent_at')->nullable()->after('email_sent_at');
            $table->timestamp('whatsapp_sent_at')->nullable()->after('sms_sent_at');

            $table->text('email_error')->nullable()->after('whatsapp_sent_at');
            $table->text('sms_error')->nullable()->after('email_error');
            $table->text('whatsapp_error')->nullable()->after('sms_error');
        });
    }

    public function down(): void
    {
        Schema::table('notification_campaign_recipients', function (Blueprint $table) {
            $table->dropColumn([
                'email_status', 'sms_status', 'whatsapp_status',
                'email_sent_at', 'sms_sent_at', 'whatsapp_sent_at',
                'email_error', 'sms_error', 'whatsapp_error'
            ]);
        });
    }
};
