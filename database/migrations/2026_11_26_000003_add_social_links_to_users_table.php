<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('website', 255)->nullable()->after('bio');
            $table->string('instagram', 255)->nullable()->after('website');
            $table->string('twitter', 255)->nullable()->after('instagram');
            $table->string('linkedin', 255)->nullable()->after('twitter');
            $table->string('youtube', 255)->nullable()->after('linkedin');
            $table->string('facebook', 255)->nullable()->after('youtube');
            $table->string('tiktok', 255)->nullable()->after('facebook');
            $table->string('behance', 255)->nullable()->after('tiktok');
            $table->string('dribbble', 255)->nullable()->after('behance');
            $table->string('github', 255)->nullable()->after('dribbble');
            $table->json('social_links')->nullable()->after('github');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'website', 'instagram', 'twitter', 'linkedin', 'youtube',
                'facebook', 'tiktok', 'behance', 'dribbble', 'github', 'social_links',
            ]);
        });
    }
};
