<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A kaam is only visible to creators once the brand has paid the full
        // budget to the platform. work_approved_at records the brand signing
        // off on the finished work so the platform can release the money.
        Schema::table('campaigns', function (Blueprint $table) {
            $table->timestamp('funded_at')->nullable()->after('status');
            $table->timestamp('work_approved_at')->nullable()->after('funded_at');
        });

        // The brand funds the kaam before a creator exists, so the payout
        // target is filled in later when a creator is accepted.
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id')->nullable()->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->timestamp('release_requested_at')->nullable()->after('released_at');
            $table->unsignedBigInteger('released_by')->nullable()->after('release_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['release_requested_at', 'released_by']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id')->nullable(false)->change();
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn(['funded_at', 'work_approved_at']);
        });
    }
};
