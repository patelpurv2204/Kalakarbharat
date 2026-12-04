<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon', 16)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Start with the crafts the platform already supports so existing
        // campaigns and creator profiles keep working after the switch.
        $now = now();
        $defaults = [
            ['Illustration', 'illustration', '🎨', 'Logos, characters, editorial art, book covers, packaging design. Artists who bring ideas to life with pen and pixels.'],
            ['Video Editing', 'video', '🎬', 'Reels, YouTube, ads, explainers, short films. Editors who make content scroll-stopping and binge-worthy.'],
            ['Brand Identity', 'brand', '✨', 'Logos, guidelines, visual systems, brand strategy. Designers who build brands that stick in your head.'],
            ['Photography', 'photo', '📸', 'Product, portrait, lifestyle, food, e-commerce. Photographers who make products look irresistible.'],
            ['Content Writing', 'writing', '✍️', 'Blogs, copy, scripts, UX writing, social media. Writers who make words work hard.'],
            ['Music & Audio', 'audio', '🎵', 'Jingles, sound design, podcast editing, voiceovers. Audio creators who set the mood.'],
            ['Animation', 'animation', '🎭', 'Motion graphics, 2D/3D, explainers, VFX. Animators who make static ideas dance.'],
            ['UI/UX Design', 'uiux', '📱', 'App design, web design, prototyping, user research. Designers who make products feel effortless.'],
            ['Meme Marketing', 'meme', '😂', 'Meme campaigns, viral content, social strategy. Creators who speak internet fluently.'],
            ['Motion Graphics', 'motion', '🖌️', 'Kinetic typography, logo animations, infographic videos. Designers who make data move.'],
        ];

        foreach ($defaults as $index => [$name, $slug, $icon, $description]) {
            DB::table('categories')->insert([
                'name' => $name,
                'slug' => $slug,
                'icon' => $icon,
                'description' => $description,
                'is_active' => true,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
