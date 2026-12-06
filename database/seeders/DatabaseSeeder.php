<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Milestone;
use App\Support\AvatarArt;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Database\Seeders\NotificationSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Creators ---
        $creators = [
            User::create([
                'name' => 'Ritu Deshpande', 'email' => 'ritu@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'illustration', 'level' => 12, 'kaam_count' => 42,
                'rating' => 4.9, 'avatar_color_1' => '#6C3CE9', 'avatar_color_2' => '#FF6B9D',
                'bio' => 'Illustrator, editor, designer, meme-maker, motion nerd.', 'location' => 'Mumbai', 'pincode' => '400001',
            ]),
            User::create([
                'name' => 'Anmol S.', 'email' => 'anmol@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'animation', 'level' => 9, 'kaam_count' => 28,
                'rating' => 4.7, 'avatar_color_1' => '#FF6B9D', 'avatar_color_2' => '#FFC947',
                'bio' => 'Motion designer and animator.', 'location' => 'Delhi', 'pincode' => '110001',
            ]),
            User::create([
                'name' => 'Kavya N.', 'email' => 'kavya@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'uiux', 'level' => 15, 'kaam_count' => 58,
                'rating' => 5.0, 'avatar_color_1' => '#22C55E', 'avatar_color_2' => '#06B6D4',
                'bio' => 'Brand Designer from Kochi.', 'location' => 'Kochi', 'pincode' => '682001',
            ]),
            User::create([
                'name' => 'Priya Sharma', 'email' => 'priya@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'writing', 'level' => 7, 'kaam_count' => 19,
                'rating' => 4.6, 'avatar_color_1' => '#F59E0B', 'avatar_color_2' => '#EF4444',
                'bio' => 'Content writer and copywriter.', 'location' => 'Bangalore', 'pincode' => '560001',
            ]),
            User::create([
                'name' => 'Ravi Kumar', 'email' => 'ravi@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'photo', 'level' => 10, 'kaam_count' => 35,
                'rating' => 4.8, 'avatar_color_1' => '#EC4899', 'avatar_color_2' => '#8B5CF6',
                'bio' => 'Photographer and visual storyteller.', 'location' => 'Chennai', 'pincode' => '600001',
            ]),
        ];

        // --- Brands ---
        $brands = [
            User::create([
                'name' => 'FinLeap', 'email' => 'finleap@example.com',
                'password' => Hash::make('password'), 'role' => 'brand',
                'company_name' => 'FinLeap', 'company_stage' => 'series-a',
                'avatar_color_1' => '#FF6B9D', 'avatar_color_2' => '#FFC947',
                'location' => 'Bangalore', 'pincode' => '560001',
            ]),
            User::create([
                'name' => 'CodeCraft', 'email' => 'codecraft@example.com',
                'password' => Hash::make('password'), 'role' => 'brand',
                'company_name' => 'CodeCraft', 'company_stage' => 'seed',
                'avatar_color_1' => '#06B6D4', 'avatar_color_2' => '#22C55E',
                'location' => 'Pune', 'pincode' => '411001',
            ]),
        ];

        // --- Admin ---
        User::create([
            'name' => 'Admin', 'email' => 'admin@example.com',
            'password' => Hash::make('password'), 'role' => 'admin',
            'avatar_color_1' => '#EF4444', 'avatar_color_2' => '#F97316',
        ]);

        // Demo accounts are ready to use: treat them as email-verified.
        User::whereNull('email_verified_at')->update(['email_verified_at' => now()]);

        // --- Campaigns ---
        $campaigns = [
            Campaign::create([
                'brand_id' => $brands[0]->id, 'title' => 'Brand Identity for FinLeap',
                'description' => 'Need a complete brand identity for our fintech startup — logo, colors, typography, and a 12-page brand guidelines document.',
                'craft' => 'brand', 'budget' => 45000, 'deadline' => '2024-09-15',
                'status' => 'open', 'applicants_count' => 8,
                'tags' => ['Logo', 'Brand Guidelines', 'Typography'],
                'deliverables' => ['Logo (primary + variations)', 'Color palette', 'Typography system', 'Brand guidelines PDF'],
            ]),
            Campaign::create([
                'brand_id' => $brands[0]->id, 'title' => 'App UI/UX Redesign',
                'description' => 'Redesign our mobile banking app with modern UI patterns and improved user flows.',
                'craft' => 'uiux', 'budget' => 85000, 'deadline' => '2024-10-01',
                'status' => 'open', 'applicants_count' => 12,
                'tags' => ['Figma', 'Prototyping', 'Mobile Design'],
                'deliverables' => ['Figma file with all screens', 'Interactive prototype', 'Design tokens'],
            ]),
            Campaign::create([
                'brand_id' => $brands[1]->id, 'title' => 'Explainer Animation',
                'description' => 'Create a 60-second explainer animation for our developer platform.',
                'craft' => 'animation', 'budget' => 60000, 'deadline' => '2024-09-30',
                'status' => 'in-progress', 'applicants_count' => 5,
                'tags' => ['After Effects', 'Motion Graphics', 'Voiceover'],
                'deliverables' => ['60s MP4 animation', 'Source files', 'Audio mix'],
            ]),
            Campaign::create([
                'brand_id' => $brands[1]->id, 'title' => 'Blog Content Series',
                'description' => 'Write 10 technical blog posts about our platform features.',
                'craft' => 'writing', 'budget' => 25000, 'deadline' => '2024-11-15',
                'status' => 'open', 'applicants_count' => 15,
                'tags' => ['Technical Writing', 'SEO', 'Developer Content'],
                'deliverables' => ['10 blog posts (1500+ words each)', 'SEO optimization'],
            ]),
        ];

        // Demo kaam is already paid for, so it is visible to creators.
        Campaign::whereIn('id', collect($campaigns)->pluck('id'))
            ->update(['funded_at' => now()]);

        // --- Applications ---
        Application::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'status' => 'accepted', 'cover_letter' => 'I have 10+ years of experience in brand identity design.',
            'proposed_budget' => 42000,
        ]);
        Application::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[2]->id,
            'status' => 'accepted', 'cover_letter' => 'UI/UX is my specialty — I have redesigned 15+ apps.',
            'proposed_budget' => 80000,
        ]);
        Application::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'status' => 'accepted', 'cover_letter' => 'Motion design is my passion.',
            'proposed_budget' => 55000,
        ]);

        // --- Payments (fees follow the same configured commission as live payments) ---
        $feePercent = (int) config('razorpay.fee_percent', 20);
        $split = fn (float $amount): array => [
            'fee' => round($amount * $feePercent / 100, 2),
            'net' => round($amount * (1 - $feePercent / 100), 2),
        ];

        Payment::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'brand_id' => $brands[0]->id, 'amount' => 45000, ...$split(45000),
            'status' => 'escrow', 'paid_at' => null,
        ]);
        Payment::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'brand_id' => $brands[1]->id, 'amount' => 55000, ...$split(55000),
            'status' => 'released', 'paid_at' => '2024-08-15',
        ]);
        Payment::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[2]->id,
            'brand_id' => $brands[0]->id, 'amount' => 80000, ...$split(80000),
            'status' => 'released', 'paid_at' => '2024-09-10',
        ]);
        Payment::create([
            'campaign_id' => $campaigns[3]->id, 'creator_id' => $creators[3]->id,
            'brand_id' => $brands[1]->id, 'amount' => 25000, ...$split(25000),
            'status' => 'released', 'paid_at' => '2024-10-02',
        ]);
        Payment::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[4]->id,
            'brand_id' => $brands[0]->id, 'amount' => 30000, ...$split(30000),
            'status' => 'escrow', 'paid_at' => null,
        ]);
        Payment::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[1]->id,
            'brand_id' => $brands[0]->id, 'amount' => 18000, ...$split(18000),
            'status' => 'released', 'paid_at' => '2024-11-05',
        ]);
        Payment::create([
            'campaign_id' => $campaigns[3]->id, 'creator_id' => $creators[0]->id,
            'brand_id' => $brands[1]->id, 'amount' => 12000, ...$split(12000),
            'status' => 'pending', 'paid_at' => null,
        ]);
        Payment::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[2]->id,
            'brand_id' => $brands[1]->id, 'amount' => 40000, ...$split(40000),
            'status' => 'released', 'paid_at' => '2024-12-18',
        ]);

        // --- Milestones ---
        // Ritu's milestones (Brand Identity for FinLeap)
        Milestone::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'title' => 'Brand Research & Moodboard', 'description' => 'Research competitors, define visual direction, create moodboard.',
            'status' => 'approved', 'order' => 1, 'due_date' => '2024-08-25',
            'delivery_url' => 'https://www.figma.com/file/ritu-moodboard',
            'delivery_notes' => 'Moodboard with 3 visual directions for FinLeap brand.',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'title' => 'Logo Concepts (3 options)', 'description' => 'Three logo concepts with color variations.',
            'status' => 'submitted', 'order' => 2, 'due_date' => '2024-08-31',
            'delivery_url' => 'https://www.figma.com/file/ritu-logos',
            'delivery_notes' => '3 logo options with primary and secondary colorways. Figma file attached.',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'title' => 'Color Palette & Typography', 'description' => 'Define brand colors, fonts, and usage rules.',
            'status' => 'in-progress', 'order' => 3, 'due_date' => '2024-09-05',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'title' => 'Brand Guidelines PDF', 'description' => '12-page brand guidelines document with all assets.',
            'status' => 'pending', 'order' => 4, 'due_date' => '2024-09-12',
        ]);

        // Kavya's milestones (App UI/UX Redesign)
        Milestone::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[2]->id,
            'title' => 'UX Audit & Wireframes', 'description' => 'Audit current app, create low-fidelity wireframes for all screens.',
            'status' => 'approved', 'order' => 1, 'due_date' => '2024-09-05',
            'delivery_url' => 'https://www.figma.com/file/kavya-wireframes',
            'delivery_notes' => 'Complete wireframe set for 15 screens with user flow diagram.',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[2]->id,
            'title' => 'High-Fidelity Mockups', 'description' => 'Pixel-perfect designs for all screens with design tokens.',
            'status' => 'in-progress', 'order' => 2, 'due_date' => '2024-09-15',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[1]->id, 'creator_id' => $creators[2]->id,
            'title' => 'Interactive Prototype', 'description' => 'Clickable prototype with transitions and animations.',
            'status' => 'pending', 'order' => 3, 'due_date' => '2024-09-25',
        ]);

        // Anmol's milestones (Explainer Animation)
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Storyboard & Concept', 'description' => 'Script breakdown, storyboard frames, and art direction.',
            'status' => 'approved', 'order' => 1, 'due_date' => '2024-08-20',
            'delivery_url' => 'https://www.figma.com/file/anmol-storyboard',
            'delivery_notes' => '30-frame storyboard with timing notes.',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Animation Draft', 'description' => 'First draft of 60-sec animation with placeholder audio.',
            'status' => 'in-progress', 'order' => 2, 'due_date' => '2024-09-01',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Final Delivery', 'description' => 'Final MP4 with audio mix and source files.',
            'status' => 'pending', 'order' => 3, 'due_date' => '2024-09-15',
        ]);

        // --- Avatars: licensed demo portraits, illustrated art for everyone else ---
        $seedPhotos = [
            'ritu@example.com' => 'ritu-deshpande.jpg',
            'anmol@example.com' => 'anmol-s.jpg',
            'kavya@example.com' => 'kavya-n.jpg',
            'priya@example.com' => 'priya-sharma.jpg',
            'ravi@example.com' => 'ravi-kumar.jpg',
        ];

        foreach (User::all() as $user) {
            if ($user->avatar || ! $user->avatar_color_1) {
                continue;
            }

            $photo = $seedPhotos[$user->email] ?? null;
            $source = $photo ? public_path('assets/images/creators/' . $photo) : null;

            if ($source && is_file($source)) {
                $path = 'avatars/seed-' . $photo;
                Storage::disk('public')->put($path, file_get_contents($source));
                $user->avatar = $path;
            } else {
                $user->avatar = AvatarArt::generateFor($user);
            }

            $user->save();
        }

        // --- Notifications ---
        $this->call(NotificationSeeder::class);
    }
}
