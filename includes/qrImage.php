<?php

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Color\Alpha;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Encoder\MatrixUtil;
use BaconQrCode\Renderer\Module\RoundnessModule;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

require_once __DIR__ . '/../vendor/autoload.php';

$Backup_qr_color = [255, 255, 255];
$selectedQrColor = $qr_color ?? $Backup_qr_color;

if (
    !is_array($selectedQrColor)
    || array_keys($selectedQrColor) !== [0, 1, 2]
    || count(array_filter($selectedQrColor, static fn ($channel): bool =>
        is_int($channel) && $channel >= 0 && $channel <= 255
    )) !== 3
) {
    throw new InvalidArgumentException('$qrcolor must be an RGB array of three integers from 0 to 255.');
}

$moduleColor = new Rgb($selectedQrColor[0], $selectedQrColor[1], $selectedQrColor[2]);
$moduleColorHex = sprintf(
    '#%02x%02x%02x',
    $selectedQrColor[0],
    $selectedQrColor[1],
    $selectedQrColor[2]
);

if (!isset($qr_data) || !is_string($qr_data) || $qr_data === '') {
    throw new InvalidArgumentException('$qr_data must be a non-empty string.');
}

$fill = Fill::uniformColor(
    new Alpha(0, $moduleColor),
    $moduleColor
);
$renderer = new ImageRenderer(
    new RendererStyle(
        300,
        4,
        new RoundnessModule(RoundnessModule::MEDIUM),
        null,
        $fill
    ),
    new SvgImageBackEnd()
);
$writer = new Writer($renderer);
$svg = $writer->writeString($qr_data);

$matrix = clone Encoder::encode($qr_data, ErrorCorrectionLevel::L())->getMatrix();
MatrixUtil::removePositionDetectionPatterns($matrix);
$diagonalBridges = '';
$radius = RoundnessModule::MEDIUM / 2;
$diagonalReach = $radius * (sqrt(2) - 1) / sqrt(2);
$bridgeExtension = 0.04;
$bridgeWidth = 0.28;

for ($y = 0; $y < $matrix->getHeight() - 1; ++$y) {
    for ($x = 0; $x < $matrix->getWidth() - 1; ++$x) {
        $topLeft = $matrix->get($x, $y) === 1;
        $topRight = $matrix->get($x + 1, $y) === 1;
        $bottomLeft = $matrix->get($x, $y + 1) === 1;
        $bottomRight = $matrix->get($x + 1, $y + 1) === 1;

        if ($topLeft && $bottomRight && ! $topRight && ! $bottomLeft) {
            $diagonalX = 1;
            $diagonalY = 1;
        } elseif ($topRight && $bottomLeft && ! $topLeft && ! $bottomRight) {
            $diagonalX = 1;
            $diagonalY = -1;
        } else {
            continue;
        }

        $centerX = $x + 1;
        $centerY = $y + 1;
        $dx = $diagonalX * ($diagonalReach + $bridgeExtension);
        $dy = $diagonalY * ($diagonalReach + $bridgeExtension);
        $diagonalBridges .= sprintf(
            '<path fill="none" stroke="%s" stroke-width="%.2F" stroke-linecap="round" d="M%.5F %.5FL%.5F %.5F"/>',
            $moduleColorHex,
            $bridgeWidth,
            $centerX - $dx,
            $centerY - $dy,
            $centerX + $dx,
            $centerY + $dy
        );
    }
}

if ($diagonalBridges !== '') {
    $groupEnd = strrpos($svg, '</g></g></svg>');
    if ($groupEnd === false) {
        throw new RuntimeException('Could not add diagonal QR module connectors to the SVG.');
    }
    $svg = substr_replace($svg, $diagonalBridges, $groupEnd, 0);
}

echo '<img alt="QR code" style="width: 100%; Height: 100%;" src="data:image/svg+xml;base64,'
    . base64_encode($svg)
    . '">';