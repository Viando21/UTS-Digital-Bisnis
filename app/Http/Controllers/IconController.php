<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IconController extends Controller
{
    public function png($size)
    {
        $size = (int) $size;
        if (!in_array($size, [192, 512])) {
            abort(404);
        }

        if (!function_exists('imagecreatetruecolor')) {
            return redirect()->route('home');
        }

        $img = imagecreatetruecolor($size, $size);

        $navy = imagecolorallocate($img, 28, 47, 91);
        imagefill($img, 0, 0, $navy);

        $blue = imagecolorallocate($img, 108, 171, 221);
        $cx = $size - $size * 0.2;
        $cy = $size * 0.2;
        $r = $size * 0.08;
        imagefilledellipse($img, (int)$cx, (int)$cy, (int)$r * 2, (int)$r * 2, $blue);

        $white = imagecolorallocate($img, 255, 255, 255);
        $fontSize = $size * 0.3;
        $text = 'AE';

        $fontFile = __DIR__ . '/../../../storage/fonts/arial.ttf';
        if (file_exists($fontFile)) {
            $bbox = imagettfbbox($fontSize, 0, $fontFile, $text);
            $tx = (int)(($size - ($bbox[2] - $bbox[0])) / 2);
            $ty = (int)(($size - ($bbox[1] - $bbox[7])) / 2);
            imagettftext($img, $fontSize, 0, $tx, $ty, $white, $fontFile, $text);
        } else {
            $cx = (int)($size / 2);
            $cy = (int)($size / 2);
            $fontSizePx = (int)($size * 0.4);
            $fontSizePx = max(5, $fontSizePx);
            $textWidth = strlen($text) * $fontSizePx * 0.6;
            $startX = (int)(($size - $textWidth) / 2);
            $startY = (int)(($size + $fontSizePx / 2) / 2);
            for ($i = 0; $i < strlen($text); $i++) {
                $charX = $startX + $i * $fontSizePx * 0.6;
                imagechar($img, 5, max(0, (int)$charX), max(0, (int)($startY - $fontSizePx / 2)), $text[$i], $white);
            }
        }

        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    public function manifest()
    {
        return response()->json([
            'name' => 'AmikomEventHub',
            'short_name' => 'AEventHub',
            'description' => 'Platform tiket event Amikom — temukan dan beli tiket event kampus',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#1C2F5B',
            'theme_color' => '#1C2F5B',
            'icons' => [
                ['src' => '/img/icons/icon-192.svg', 'sizes' => '192x192', 'type' => 'image/svg+xml'],
                ['src' => '/img/icons/icon-512.svg', 'sizes' => '512x512', 'type' => 'image/svg+xml'],
                ['src' => '/icon/png/192', 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => '/icon/png/512', 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => '/icon/png/192', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ]);
    }
}
