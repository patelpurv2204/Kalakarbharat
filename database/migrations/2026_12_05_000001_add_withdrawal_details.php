<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('payout_method', 10)->nullable()->after('pincode');
            $table->string('payout_upi', 120)->nullable()->after('payout_method');
            $table->string('payout_account_name', 120)->nullable()->after('payout_upi');
            $table->string('payout_account_number', 40)->nullable()->after('payout_account_name');
            $table->string('payout_ifsc', 20)->nullable()->after('payout_account_number');
        });

        Schema::table('payout_requests', function (Blueprint $table) {
            // Snapshot of where the money should go, kept on the request so a
            // later profile edit cannot rewrite the history of a transfer.
            $table->string('payout_details', 255)->nullable()->after('note');
            // UTR / transfer reference the platform got from the bank.
            $table->string('reference', 120)->nullable()->after('admin_note');
        });
    }

    public function down(): void
    {
        Schema::table('payout_requests', function (Blueprint $table) {
            $table->dropColumn(['payout_details', 'reference']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'payout_method', 'payout_upi', 'payout_account_name',
                'payout_account_number', 'payout_ifsc',
            ]);
        });
    }
};
