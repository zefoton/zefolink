<?php

namespace App\Support;

use App\Models\Biolink;

/**
 * Biolink design templates + color helpers (v1.4.0).
 *
 * Five presets replace the old free-form "custom CSS / gradient" box. Every
 * template is driven entirely by the shape/color fields stored on the biolink
 * (background_color, secondary_color, button_color, button_text_color,
 * text_color) so the editor only ever deals with pickers and buttons.
 */
class BiolinkTheme
{
    public const THEMES = ['classic', 'gradient', 'morph', 'nature', 'minimal'];

    public const LABELS = [
        'classic' => 'Klasik',
        'gradient' => 'Gradasi',
        'morph' => 'Morph',
        'nature' => 'Alam',
        'minimal' => 'Minimal',
    ];

    public const DESCRIPTIONS = [
        'classic' => 'Warna polos bersih. Cocok untuk profil profesional.',
        'gradient' => 'Perpaduan dua warna latar yang mulus.',
        'morph' => 'Sorotan lembut di sudut halaman, nuansa modern.',
        'nature' => 'Pola halus seperti dedaunan di atas warna natural.',
        'minimal' => 'Latar sangat sederhana dengan cahaya lembut di atas.',
    ];

    /** Hex color pairs shown as swatches in the theme picker. */
    public const PREVIEWS = [
        'classic' => ['#0f172a', '#ffffff'],
        'gradient' => ['#6366f1', '#ec4899'],
        'morph' => ['#111827', '#22d3ee'],
        'nature' => ['#14532d', '#a3e635'],
        'minimal' => ['#f8fafc', '#94a3b8'],
    ];

    public static function label(string $theme): string
    {
        return self::LABELS[$theme] ?? $theme;
    }

    public static function defaultSecondary(?Biolink $biolink = null): string
    {
        return ($biolink?->theme_mode ?? 'light') === 'dark' ? '#818cf8' : '#6366f1';
    }

    public static function defaultBackground(?Biolink $biolink = null): string
    {
        return ($biolink?->theme_mode ?? 'light') === 'dark' ? '#0b1220' : '#ffffff';
    }

    public static function defaultButton(?Biolink $biolink = null): string
    {
        return ($biolink?->theme_mode ?? 'light') === 'dark' ? '#ffffff' : '#111827';
    }

    public static function defaultText(?Biolink $biolink = null): string
    {
        return ($biolink?->theme_mode ?? 'light') === 'dark' ? '#f4f4f5' : '#1f2937';
    }

    public static function autoButtonText(string $buttonColor): string
    {
        return self::isLight($buttonColor) ? '#111827' : '#ffffff';
    }

    public static function mix(string $from, string $to, float $t): string
    {
        $from = ltrim($from, '#');
        $to = ltrim($to, '#');
        $r = (int) round(hexdec(substr($from, 0, 2)) + (hexdec(substr($to, 0, 2)) - hexdec(substr($from, 0, 2))) * $t);
        $g = (int) round(hexdec(substr($from, 2, 2)) + (hexdec(substr($to, 2, 2)) - hexdec(substr($from, 2, 2))) * $t);
        $b = (int) round(hexdec(substr($from, 4, 2)) + (hexdec(substr($to, 4, 2)) - hexdec(substr($from, 4, 2))) * $t);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    /**
     * WCAG-ish relative luminance check to decide light vs dark contrast.
     */
    public static function isLight(string $hex): bool
    {
        $hex = ltrim($hex, '#');
        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;

        $linear = fn (float $c): float => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;

        return 0.2126 * $linear($r) + 0.7152 * $linear($g) + 0.0722 * $linear($b) > 0.5;
    }

    public static function rgba(string $hex, float $alpha): string
    {
        $hex = ltrim($hex, '#');

        return sprintf('rgba(%d, %d, %d, %s)',
            (int) hexdec(substr($hex, 0, 2)),
            (int) hexdec(substr($hex, 2, 2)),
            (int) hexdec(substr($hex, 4, 2)),
            rtrim(rtrim(number_format($alpha, 3, '.', ''), '0'), '.')
        );
    }
}