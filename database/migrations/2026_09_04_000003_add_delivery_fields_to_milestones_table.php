<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('milestones', function (Blueprint $table) {
            $table->text('delivery_url')->nullable()->after('due_date');
            $table->text('delivery_notes')->nullable()->after('delivery_url');
            $table->text('revision_notes')->nullable()->after('delivery_notes');
        });
    }

    public function down(): void
    {
        Schema::table('milestones', function (Blueprint $table) {
            $table->dropColumn(['delivery_url', 'delivery_notes', 'revision_notes']);
        });
    }
};
