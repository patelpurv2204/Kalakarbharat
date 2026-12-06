<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('milestones', function (Blueprint $table) {
            $table->string('delivery_file')->nullable()->after('delivery_notes');
            $table->string('delivery_file_name')->nullable()->after('delivery_file');
        });
    }

    public function down(): void
    {
        Schema::table('milestones', function (Blueprint $table) {
            $table->dropColumn(['delivery_file', 'delivery_file_name']);
        });
    }
};
