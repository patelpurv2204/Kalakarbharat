<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Milestone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
                'bio' => 'Illustrator, editor, designer, meme-maker, motion nerd.', 'location' => 'Mumbai',
            ]),
            User::create([
                'name' => 'Anmol S.', 'email' => 'anmol@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'animation', 'level' => 9, 'kaam_count' => 28,
                'rating' => 4.7, 'avatar_color_1' => '#FF6B9D', 'avatar_color_2' => '#FFC947',
                'bio' => 'Motion designer and animator.', 'location' => 'Delhi',
            ]),
            User::create([
                'name' => 'Kavya N.', 'email' => 'kavya@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'uiux', 'level' => 15, 'kaam_count' => 58,
                'rating' => 5.0, 'avatar_color_1' => '#22C55E', 'avatar_color_2' => '#06B6D4',
                'bio' => 'Brand Designer from Kochi.', 'location' => 'Kochi',
            ]),
            User::create([
                'name' => 'Priya Sharma', 'email' => 'priya@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'writing', 'level' => 7, 'kaam_count' => 19,
                'rating' => 4.6, 'avatar_color_1' => '#F59E0B', 'avatar_color_2' => '#EF4444',
                'bio' => 'Content writer and copywriter.', 'location' => 'Bangalore',
            ]),
            User::create([
                'name' => 'Ravi Kumar', 'email' => 'ravi@example.com',
                'password' => Hash::make('password'), 'role' => 'creator',
                'craft' => 'photo', 'level' => 10, 'kaam_count' => 35,
                'rating' => 4.8, 'avatar_color_1' => '#EC4899', 'avatar_color_2' => '#8B5CF6',
                'bio' => 'Photographer and visual storyteller.', 'location' => 'Chennai',
            ]),
        ];

        // --- Brands ---
        $brands = [
            User::create([
                'name' => 'FinLeap', 'email' => 'finleap@example.com',
                'password' => Hash::make('password'), 'role' => 'brand',
                'company_name' => 'FinLeap', 'company_stage' => 'series-a',
                'avatar_color_1' => '#FF6B9D', 'avatar_color_2' => '#FFC947',
                'location' => 'Bangalore',
            ]),
            User::create([
                'name' => 'CodeCraft', 'email' => 'codecraft@example.com',
                'password' => Hash::make('password'), 'role' => 'brand',
                'company_name' => 'CodeCraft', 'company_stage' => 'seed',
                'avatar_color_1' => '#06B6D4', 'avatar_color_2' => '#22C55E',
                'location' => 'Pune',
            ]),
        ];

        // --- Admin ---
        User::create([
            'name' => 'Admin', 'email' => 'admin@example.com',
            'password' => Hash::make('password'), 'role' => 'admin',
            'avatar_color_1' => '#EF4444', 'avatar_color_2' => '#F97316',
        ]);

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

        // --- Applications ---
        Application::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'status' => 'pending', 'cover_letter' => 'I have 10+ years of experience in brand identity design.',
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

        // --- Payments ---
        Payment::create([
            'campaign_id' => $campaigns[0]->id, 'creator_id' => $creators[0]->id,
            'brand_id' => $brands[0]->id, 'amount' => 45000, 'fee' => 2250,
            'net' => 42750, 'status' => 'escrow', 'paid_at' => null,
        ]);
        Payment::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'brand_id' => $brands[1]->id, 'amount' => 55000, 'fee' => 2750,
            'net' => 52250, 'status' => 'released', 'paid_at' => '2024-08-15',
        ]);

        // --- Conversations & Messages ---
        $conv = Conversation::create(['campaign_id' => $campaigns[0]->id]);
        $conv->participants()->attach([$creators[0]->id, $brands[0]->id]);

        Message::create([
            'conversation_id' => $conv->id, 'sender_id' => $brands[0]->id,
            'body' => 'Hey Ritu! Loved your portfolio.',
        ]);
        Message::create([
            'conversation_id' => $conv->id, 'sender_id' => $creators[0]->id,
            'body' => 'Hi! Yes, I\'m available.',
        ]);
        Message::create([
            'conversation_id' => $conv->id, 'sender_id' => $brands[0]->id,
            'body' => 'How about a call tomorrow 3pm?',
        ]);

        // --- Milestones ---
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Storyboard & Concept', 'status' => 'approved',
            'order' => 1, 'due_date' => '2024-08-20',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Animation Draft', 'status' => 'in-progress',
            'order' => 2, 'due_date' => '2024-09-01',
        ]);
        Milestone::create([
            'campaign_id' => $campaigns[2]->id, 'creator_id' => $creators[1]->id,
            'title' => 'Final Delivery', 'status' => 'pending',
            'order' => 3, 'due_date' => '2024-09-15',
        ]);
    }
}
