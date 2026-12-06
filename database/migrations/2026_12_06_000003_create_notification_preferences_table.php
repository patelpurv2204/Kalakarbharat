<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // application | message | milestone | deadline | payment | review | campaign | system
            $table->string('event', 40);
            $table->boolean('in_app')->default(true);
            $table->boolean('email')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'event']);
        });

        Schema::table('users', function (Blueprint $table) {
            // A once-a-day summary of unread activity.
            $table->boolean('digest_opt_in')->default(false)->after('kyc_note');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('digest_opt_in');
        });

        Schema::dropIfExists('notification_preferences');
    }
};
