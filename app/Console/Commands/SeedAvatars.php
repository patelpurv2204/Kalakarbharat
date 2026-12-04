<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\AvatarArt;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SeedAvatars extends Command
{
    protected $signature = 'avatars:seed {--fresh : Replace the old letter-tile placeholders with real portraits or illustrated avatars}';

    protected $description = 'Assign licensed demo portraits, or generate original illustrated avatars, for users without an uploaded photo';

    /**
     * Bundled, licensed demo portraits for the seeded creators.
     * Credits live in public/assets/images/creators/CREDITS.md and on /credits.
     */
    private const DEMO_PHOTOS = [
        'ritu@example.com' => 'ritu-deshpande.jpg',
        'anmol@example.com' => 'anmol-s.jpg',
        'kavya@example.com' => 'kavya-n.jpg',
        'priya@example.com' => 'priya-sharma.jpg',
        'ravi@example.com' => 'ravi-kumar.jpg',
    ];

    public function handle()
    {
        $created = 0;
        $replaced = 0;

        foreach (User::whereNotNull('avatar_color_1')->get() as $user) {
            $hasFile = $user->avatar && Storage::disk('public')->exists($user->avatar);
            $isOldTile = $hasFile && $this->isLetterTile($user->avatar);

            // Keep real uploads and already-illustrated avatars untouched.
            if ($hasFile && ! ($isOldTile && $this->option('fresh'))) {
                continue;
            }

            $previous = $user->avatar;
            $user->avatar = $this->avatarFor($user);
            $user->save();

            if ($isOldTile && $previous && $previous !== $user->avatar) {
                Storage::disk('public')->delete($previous);
            }

            if ($isOldTile) {
                $replaced++;
            } else {
                $created++;
            }

            $this->line("  ✓ {$user->name} → {$user->avatar}");
        }

        $this->info("Avatars: {$created} created, {$replaced} replaced.");

        return self::SUCCESS;
    }

    private function avatarFor(User $user): string
    {
        $photo = self::DEMO_PHOTOS[$user->email] ?? null;
        $source = $photo ? public_path('assets/images/creators/' . $photo) : null;

        if ($source && is_file($source)) {
            $path = 'avatars/seed-' . $photo;

            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, file_get_contents($source));
            }

            return $path;
        }

        return AvatarArt::generateFor($user);
    }

    /**
     * The previous generator produced 200x200 PNG letter tiles.
     */
    private function isLetterTile(string $path): bool
    {
        if (! str_ends_with($path, '.png')) {
            return false;
        }

        $info = @getimagesize(Storage::disk('public')->path($path));

        return $info !== false && $info[0] === 200 && $info[1] === 200;
    }
}
