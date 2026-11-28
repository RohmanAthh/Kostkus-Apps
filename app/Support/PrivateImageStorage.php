<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PrivateImageStorage
{
    /**
     * Re-encodes uploaded image via GD to strip EXIF/GPS metadata and stores it on the private disk.
     */
    public static function store(UploadedFile $file, string $directory, int $maxDimension = 1600, int $quality = 82): string
    {
        $raw = file_get_contents($file->getRealPath());

        if ($raw === false) {
            throw new RuntimeException('Gagal membaca file gambar.');
        }

        $source = @imagecreatefromstring($raw);

        if ($source === false) {
            throw new RuntimeException('Format gambar tidak didukung atau rusak.');
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > $maxDimension || $height > $maxDimension) {
            $ratio = min($maxDimension / $width, $maxDimension / $height);
            $targetWidth = max(1, (int) round($width * $ratio));
            $targetHeight = max(1, (int) round($height * $ratio));

            $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefill($canvas, 0, 0, $white);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
            imagedestroy($source);
            $source = $canvas;
        } else {
            $canvas = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefill($canvas, 0, 0, $white);
            imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);
            imagedestroy($source);
            $source = $canvas;
        }

        ob_start();
        imagejpeg($source, null, $quality);
        $encoded = ob_get_clean();
        imagedestroy($source);

        if (! is_string($encoded) || $encoded === '') {
            throw new RuntimeException('Gagal memproses gambar.');
        }

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.jpg';
        Storage::disk('local')->put($path, $encoded);

        return $path;
    }

    public static function signedUrl(?string $path, int $minutes = 15): ?string
    {
        if ($path === null || $path === '' || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        $url = Storage::disk('local')->temporaryUrl($path, now()->addMinutes($minutes));

        if (! app()->runningInConsole() && request()->getHost() !== '') {
            $parsed = parse_url($url);
            if (is_array($parsed) && isset($parsed['path'])) {
                $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                return request()->getSchemeAndHttpHost().$parsed['path'].$query;
            }
        }

        return $url;
    }

    public static function delete(?string $path): void
    {
        if ($path !== null && $path !== '' && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
