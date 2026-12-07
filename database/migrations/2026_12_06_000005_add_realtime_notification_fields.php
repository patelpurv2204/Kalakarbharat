<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Real-time notifications need a grouping key (to collapse repeats), a free
 * form data payload, sound/push preferences and the Web Push subscriptions.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->json('data')->nullable()->after('is_read');
            $table->string('group_key', 191)->nullable()->after('data');
            $table->index(['user_id', 'is_read', 'created_at'], 'notifications_user_read_created_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notification_sound')->default(true)->after('digest_opt_in');
            $table->boolean('push_notifications')->default(false)->after('notification_sound');
        });

        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('endpoint', 500);
            $table->string('public_key')->nullable();
            $table->string('auth_token')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'endpoint'], 'push_subscriptions_user_endpoint_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notification_sound', 'push_notifications']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_user_read_created_index');
            $table->dropColumn(['data', 'group_key']);
        });
    }
};
