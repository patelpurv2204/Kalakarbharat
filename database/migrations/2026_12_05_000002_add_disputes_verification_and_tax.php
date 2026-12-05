<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // The platform checked the creator's UPI/bank details before paying.
            $table->timestamp('payout_verified_at')->nullable()->after('payout_ifsc');
            $table->foreignId('payout_verified_by')->nullable()->after('payout_verified_at')
                ->constrained('users')->nullOnDelete();
        });

        // Closing an account must never erase the money history, so accounts
        // are soft deleted and drop out of normal queries.
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('payout_requests', function (Blueprint $table) {
            $table->decimal('tds_amount', 12, 2)->default(0)->after('amount');
            $table->decimal('net_amount', 12, 2)->nullable()->after('tds_amount');
        });

        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('raised_by')->constrained('users')->cascadeOnDelete();
            $table->string('reason', 120);
            $table->text('details')->nullable();
            $table->enum('status', ['open', 'resolved', 'dismissed'])->default('open');
            // released_to_creator | refunded_to_brand | dismissed
            $table->string('resolution', 40)->nullable();
            $table->string('admin_note', 500)->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disputes');

        Schema::table('payout_requests', function (Blueprint $table) {
            $table->dropColumn(['tds_amount', 'net_amount']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('payout_verified_by');
            $table->dropColumn('payout_verified_at');
        });
    }
};
