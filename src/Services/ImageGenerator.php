<?php

declare(strict_types=1);

namespace App\Services;

class ImageGenerator
{
    private array $colors = [
        [37, 99, 235],
        [16, 185, 129],
        [245, 158, 11],
        [239, 68, 68],
        [139, 92, 246],
        [236, 72, 153],
    ];

    public function generate(string $outputPath, string $text, int $colorIndex): void
    {
        $color = $this->colors[$colorIndex % count($this->colors)];

        $img = imagecreatetruecolor(800, 400);
        $bg = imagecolorallocate($img, $color[0], $color[1], $color[2]);
        $fg = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $bg);
        imagestring($img, 5, 20, 185, substr($text, 0, 50), $fg);
        imagejpeg($img, $outputPath, 85);
        imagedestroy($img);
    }
}
