<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * Generates original, licence-free illustrated avatars for users who have not
 * uploaded a photo. Everything is drawn locally with GD from brand colours, so
 * no stock imagery or attribution is involved.
 */
class AvatarArt
{
    private const INK = '#150C2B';
    private const VIOLET = '#6C3CE9';
    private const PINK = '#FF4D94';
    private const LIME = '#CFFF4D';
    private const CORAL = '#FF7A45';

    /** Hair colours used across the variants, all from the brand palette. */
    private const HAIR = [self::INK, '#2A0A3D', self::VIOLET, self::PINK, self::CORAL];

    /**
     * Draw an avatar for the user and store it on the public disk.
     * Returns the storage-relative path (used exactly like an uploaded avatar).
     */
    public static function generateFor(User $user): string
    {
        $path = 'avatars/kb-avatar-' . substr(sha1($user->name . '|' . $user->avatar_color_1 . '|' . $user->id), 0, 12) . '.png';
        Storage::disk('public')->put($path, self::png($user->name, $user->avatar_color_1, $user->avatar_color_2));

        return $path;
    }

    /**
     * Render the avatar as PNG bytes. Deterministic for the same name/colours.
     */
    public static function png(string $name, ?string $color1 = null, ?string $color2 = null): string
    {
        $hash = sha1($name . '|' . $color1);
        $variant = hexdec(substr($hash, 0, 4)) % 8;

        $from = self::rgb($color1 ?: self::VIOLET);
        $to = self::rgb($color2 ?: self::PINK);

        // Draw at 2x and downsample so the edges stay smooth.
        $s = 800;
        $canvas = imagecreatetruecolor($s, $s);
        imagealphablending($canvas, true);

        self::gradient($canvas, $s, $from, $to);
        self::decor($canvas, $s, $variant);

        $hair = self::rgb(self::HAIR[$variant % count(self::HAIR)]);
        $skin = [246, 243, 255];
        $body = $variant % 3 === 1 ? self::rgb('#2A0A3D') : self::rgb(self::INK);

        // Neck sits behind both the shoulders and the head so no seam shows.
        imagefilledrectangle($canvas, (int) ($s * 0.435), (int) ($s * 0.58), (int) ($s * 0.565), (int) ($s * 0.86), self::allocate($canvas, $skin));
        imagefilledellipse($canvas, (int) ($s / 2), (int) ($s * 1.14), (int) ($s * 0.96), (int) ($s * 0.76), self::allocate($canvas, $body));

        // Collar highlight so the shoulders read as clothing, not a blob.
        imagesetthickness($canvas, (int) ($s * 0.016));
        imagearc($canvas, (int) ($s / 2), (int) ($s * 0.88), (int) ($s * 0.3), (int) ($s * 0.22), 200, 340, self::allocate($canvas, self::rgb(self::LIME), 24));

        self::backHair($canvas, $s, $variant, $hair);
        imagefilledellipse($canvas, (int) ($s / 2), (int) ($s * 0.44), (int) ($s * 0.38), (int) ($s * 0.43), self::allocate($canvas, $skin));
        // Soft shadow just under the chin.
        imagefilledellipse($canvas, (int) ($s / 2), (int) ($s * 0.645), (int) ($s * 0.17), (int) ($s * 0.05), self::allocate($canvas, self::rgb(self::INK), 118));

        // Fringe / cap over the forehead.
        if ($variant !== 3) {
            imagefilledarc($canvas, (int) ($s / 2), (int) ($s * 0.44), (int) ($s * 0.39), (int) ($s * 0.44), 180, 360, self::allocate($canvas, $hair), IMG_ARC_PIE);
        }

        self::face($canvas, $s, $variant);
        self::accessory($canvas, $s, $variant);

        $out = imagecreatetruecolor(400, 400);
        imagecopyresampled($out, $canvas, 0, 0, 0, 0, 400, 400, $s, $s);
        imagedestroy($canvas);

        ob_start();
        imagepng($out, null, 7);
        $bytes = ob_get_clean();
        imagedestroy($out);

        return $bytes;
    }

    // ------------------------------------------------------------------ parts

    private static function gradient($im, int $s, array $from, array $to): void
    {
        for ($y = 0; $y < $s; $y++) {
            $t = $y / $s;
            $color = self::allocate($im, [
                (int) round($from[0] + ($to[0] - $from[0]) * $t),
                (int) round($from[1] + ($to[1] - $from[1]) * $t),
                (int) round($from[2] + ($to[2] - $from[2]) * $t),
            ]);
            imageline($im, 0, $y, $s, $y, $color);
        }
    }

    /** Background decoration: rings, dots and soft blobs in brand colours. */
    private static function decor($im, int $s, int $variant): void
    {
        imagesetthickness($im, (int) ($s * 0.018));
        imageellipse($im, (int) ($s * 0.86), (int) ($s * 0.12), (int) ($s * 0.34), (int) ($s * 0.34), self::allocate($im, [255, 255, 255], 112));
        imagefilledellipse($im, (int) ($s * 0.09), (int) ($s * 0.88), (int) ($s * 0.34), (int) ($s * 0.34), self::allocate($im, self::rgb(self::INK), 104));

        $dot = self::allocate($im, [255, 255, 255], 96);
        for ($i = 0; $i < 6; $i++) {
            $x = (int) ($s * (0.1 + ($i % 3) * 0.075));
            $y = (int) ($s * (0.1 + intdiv($i, 3) * 0.075));
            imagefilledellipse($im, $x, $y, (int) ($s * 0.026), (int) ($s * 0.026), $dot);
        }
    }

    private static function backHair($im, int $s, int $variant, array $hair): void
    {
        $color = self::allocate($im, $hair);
        $cx = (int) ($s / 2);

        switch ($variant) {
            case 1: // bob
            case 6:
                imagefilledellipse($im, $cx, (int) ($s * 0.43), (int) ($s * 0.44), (int) ($s * 0.49), $color);
                break;
            case 2: // bun
            case 7:
                imagefilledellipse($im, $cx, (int) ($s * 0.42), (int) ($s * 0.42), (int) ($s * 0.47), $color);
                imagefilledellipse($im, $cx, (int) ($s * 0.12), (int) ($s * 0.21), (int) ($s * 0.21), $color);
                break;
            case 3: // afro
                imagefilledellipse($im, $cx, (int) ($s * 0.4), (int) ($s * 0.58), (int) ($s * 0.56), $color);
                imagefilledellipse($im, (int) ($s * 0.26), (int) ($s * 0.28), (int) ($s * 0.24), (int) ($s * 0.24), $color);
                imagefilledellipse($im, (int) ($s * 0.74), (int) ($s * 0.28), (int) ($s * 0.24), (int) ($s * 0.24), $color);
                break;
            case 4: // long
                imagefilledellipse($im, $cx, (int) ($s * 0.43), (int) ($s * 0.43), (int) ($s * 0.48), $color);
                imagefilledrectangle($im, (int) ($s * 0.29), (int) ($s * 0.42), (int) ($s * 0.35), (int) ($s * 0.78), $color);
                imagefilledrectangle($im, (int) ($s * 0.65), (int) ($s * 0.42), (int) ($s * 0.71), (int) ($s * 0.78), $color);
                break;
        }
    }

    private static function face($im, int $s, int $variant): void
    {
        $glasses = in_array($variant, [3, 5], true);
        $ink = self::allocate($im, self::rgb(self::INK));

        if (! $glasses) {
            imagefilledellipse($im, (int) ($s * 0.435), (int) ($s * 0.45), (int) ($s * 0.036), (int) ($s * 0.042), $ink);
            imagefilledellipse($im, (int) ($s * 0.565), (int) ($s * 0.45), (int) ($s * 0.036), (int) ($s * 0.042), $ink);
        }

        imagesetthickness($im, (int) ($s * 0.014));
        imagearc($im, (int) ($s / 2), (int) ($s * 0.49), (int) ($s * 0.14), (int) ($s * 0.1), 25, 155, $ink);

        // Soft cheek tint.
        $blush = self::allocate($im, self::rgb(self::PINK), 108);
        imagefilledellipse($im, (int) ($s * 0.34), (int) ($s * 0.505), (int) ($s * 0.07), (int) ($s * 0.045), $blush);
        imagefilledellipse($im, (int) ($s * 0.66), (int) ($s * 0.505), (int) ($s * 0.07), (int) ($s * 0.045), $blush);
    }

    private static function accessory($im, int $s, int $variant): void
    {
        if (in_array($variant, [3, 5], true)) {
            $ink = self::allocate($im, self::rgb(self::INK));
            imagesetthickness($im, (int) ($s * 0.016));
            imageellipse($im, (int) ($s * 0.435), (int) ($s * 0.45), (int) ($s * 0.13), (int) ($s * 0.13), $ink);
            imageellipse($im, (int) ($s * 0.565), (int) ($s * 0.45), (int) ($s * 0.13), (int) ($s * 0.13), $ink);
            imageline($im, (int) ($s * 0.5), (int) ($s * 0.45), (int) ($s * 0.5), (int) ($s * 0.45), $ink);
            imageline($im, (int) ($s * 0.37), (int) ($s * 0.44), (int) ($s * 0.29), (int) ($s * 0.43), $ink);
            imageline($im, (int) ($s * 0.63), (int) ($s * 0.44), (int) ($s * 0.71), (int) ($s * 0.43), $ink);
        }

        if (in_array($variant, [6, 7], true)) {
            $lime = self::allocate($im, self::rgb(self::LIME));
            imagesetthickness($im, (int) ($s * 0.034));
            imagearc($im, (int) ($s / 2), (int) ($s * 0.43), (int) ($s * 0.5), (int) ($s * 0.52), 195, 345, $lime);
            imagefilledellipse($im, (int) ($s * 0.25), (int) ($s * 0.47), (int) ($s * 0.1), (int) ($s * 0.15), $lime);
            imagefilledellipse($im, (int) ($s * 0.75), (int) ($s * 0.47), (int) ($s * 0.1), (int) ($s * 0.15), $lime);
        }

        if (in_array($variant, [0, 2, 4], true)) {
            $earring = self::allocate($im, self::rgb(self::LIME));
            imagefilledellipse($im, (int) ($s * 0.31), (int) ($s * 0.53), (int) ($s * 0.032), (int) ($s * 0.032), $earring);
        }
    }

    // ------------------------------------------------------------------ utils

    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function allocate($im, array $rgb, int $alpha = 0): int
    {
        return imagecolorallocatealpha($im, $rgb[0], $rgb[1], $rgb[2], $alpha);
    }
}
