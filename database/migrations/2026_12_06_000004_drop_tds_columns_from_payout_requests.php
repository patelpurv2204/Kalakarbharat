<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * TDS is no longer deducted: creators receive the full withdrawal amount.
 * The historical figures live in storage/app/archives/tds-archive-*.csv.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payout_requests', function (Blueprint $table) {
            $table->dropColumn(['tds_amount', 'net_amount']);
        });
    }

    public function down(): void
    {
        Schema::table('payout_requests', function (Blueprint $table) {
            $table->decimal('tds_amount', 12, 2)->default(0)->after('amount');
            $table->decimal('net_amount', 12, 2)->nullable()->after('tds_amount');
        });
    }
};
