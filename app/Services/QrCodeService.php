<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;

class QrCodeService
{
    /**
     * Render QR code data as a PNG binary string.
     */
    public function png(string $data, int $size = 320): string
    {
        return (new Builder(
            writer: new PngWriter,
            validateResult: false,
            data: $data,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 12,
        ))->build()->getString();
    }

    /**
     * Render QR code data as an inline data URI.
     */
    public function dataUri(string $data, int $size = 320): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($data, $size));
    }
}
