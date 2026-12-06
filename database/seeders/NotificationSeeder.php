<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $creators = User::where('role', 'creator')->get();
        $brands = User::where('role', 'brand')->get();

        if ($creators->isEmpty() || $brands->isEmpty()) {
            return;
        }

        // --- Notifications for Creator 1 (Ritu) ---
        Notification::createFor(
            userId: $creators[0]->id,
            type: 'application',
            title: 'Your application was accepted for App UI/UX Redesign',
            body: 'Congratulations! FinLeap wants to work with you on this project.',
            icon: '🎉',
            link: '/creator/applications',
            fromUserId: $brands[0]->id
        );
        Notification::createFor(
            userId: $creators[0]->id,
            type: 'campaign',
            title: 'New kaam posted that matches your craft',
            body: 'FinLeap posted "Brand Identity for FinLeap" — illustration · ₹45,000',
            icon: '✨',
            link: '/campaigns',
            fromUserId: $brands[0]->id
        );
        Notification::createFor(
            userId: $creators[0]->id,
            type: 'milestone',
            title: 'Milestone approved: Storyboard & Concept',
            body: 'Your storyboard for Explainer Animation has been approved by CodeCraft.',
            icon: '✅',
            link: '/creator/projects',
            fromUserId: $brands[1]->id
        );
        Notification::createFor(
            userId: $creators[0]->id,
            type: 'system',
            title: 'Welcome to KalakarBharat!',
            body: 'Complete your profile to get discovered by top brands. Add a bio, craft, and portfolio link.',
            icon: '🌟',
            link: '/creator/profile'
        );

        // --- Notifications for Creator 2 (Anmol) ---
        Notification::createFor(
            userId: $creators[1]->id,
            type: 'application',
            title: 'Your application was accepted for Explainer Animation',
            body: 'CodeCraft accepted your application! Time to create something amazing.',
            icon: '🎉',
            link: '/creator/applications',
            fromUserId: $brands[1]->id
        );

        // --- Notifications for Creator 3 (Kavya) ---
        Notification::createFor(
            userId: $creators[2]->id,
            type: 'campaign',
            title: 'New kaam posted that matches your craft',
            body: 'CodeCraft posted "Blog Content Series" — writing · ₹25,000',
            icon: '✨',
            link: '/campaigns',
            fromUserId: $brands[1]->id
        );

        // --- Notifications for Brand 1 (FinLeap) ---
        Notification::createFor(
            userId: $brands[0]->id,
            type: 'application',
            title: 'applied to your campaign Brand Identity for FinLeap',
            body: $creators[0]->name.' (illustration) wants to work on this.',
            icon: '📋',
            link: '/brand/applicants',
            fromUserId: $creators[0]->id
        );
        Notification::createFor(
            userId: $brands[0]->id,
            type: 'application',
            title: 'applied to your campaign App UI/UX Redesign',
            body: $creators[2]->name.' (uiux) wants to work on this.',
            icon: '📋',
            link: '/brand/applicants',
            fromUserId: $creators[2]->id
        );

        // --- Notifications for Brand 2 (CodeCraft) ---
        Notification::createFor(
            userId: $brands[1]->id,
            type: 'application',
            title: 'applied to your campaign Explainer Animation',
            body: $creators[1]->name.' (animation) wants to work on this.',
            icon: '📋',
            link: '/brand/applicants',
            fromUserId: $creators[1]->id
        );
    }
}
