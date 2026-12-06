<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Optional tax ID, encrypted at rest like the bank account number.
            $table->string('pan', 20)->nullable()->after('payout_ifsc');
            // none | submitted | verified | rejected
            $table->string('kyc_status', 20)->default('none')->after('pan');
            $table->string('kyc_note', 500)->nullable()->after('kyc_status');
            $table->timestamp('kyc_reviewed_at')->nullable()->after('kyc_note');
            $table->foreignId('kyc_reviewed_by')->nullable()->after('kyc_reviewed_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kyc_reviewed_by');
            $table->dropColumn(['pan', 'kyc_status', 'kyc_note', 'kyc_reviewed_at']);
        });
    }
};
