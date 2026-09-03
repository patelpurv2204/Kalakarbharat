<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['creator', 'brand', 'admin'])->default('creator');
            $table->string('craft')->nullable(); // illustration, animation, uiux, writing, photo, audio, social
            $table->integer('level')->default(1);
            $table->integer('kaam_count')->default(0);
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->string('avatar_color_1')->default('#6C3CE9');
            $table->string('avatar_color_2')->default('#FF6B9D');
            $table->text('bio')->nullable();
            $table->string('location')->nullable();
            $table->string('company_name')->nullable(); // for brands
            $table->string('company_stage')->nullable(); // for brands: seed, series-a, etc.
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
