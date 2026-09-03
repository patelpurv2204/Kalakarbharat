<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('craft'); // illustration, animation, uiux, writing, brand, photo, audio, social
            $table->decimal('budget', 12, 2);
            $table->date('deadline');
            $table->enum('status', ['open', 'in-progress', 'completed', 'cancelled'])->default('open');
            $table->integer('applicants_count')->default(0);
            $table->json('tags')->nullable();
            $table->json('deliverables')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
