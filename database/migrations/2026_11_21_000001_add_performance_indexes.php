<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->index(['status', 'deadline'], 'campaigns_status_deadline_index');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['conversation_id', 'id'], 'messages_conversation_id_id_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index(['campaign_id', 'status'], 'payments_campaign_id_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropIndex('campaigns_status_deadline_index');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('messages_conversation_id_id_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_campaign_id_status_index');
        });
    }
};
