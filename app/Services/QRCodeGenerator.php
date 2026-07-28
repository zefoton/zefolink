<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeGenerator
{
    /**
     * Generate an SVG QR code for the given content and return it as a
     * base64 data URI suitable for embedding in an <img> tag.
     */
    public function dataUri(string $content, int $size = 200): string
    {
        $svg = QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($content);

        return 'data:image/svg+xml;base64,'.base64_encode((string) $svg);
    }

    /**
     * Generate raw SVG markup.
     */
    public function svg(string $content, int $size = 200): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($content);
    }
}
