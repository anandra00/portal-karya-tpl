<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Kompres dan simpan gambar ke disk 'public' secara aman.
     * Ekstensi diturunkan dari MIME hasil pemeriksaan server, bukan dari nama file klien.
     */
    public static function store(UploadedFile $uploadedFile, string $folder, int $quality = 78): string
    {
        $folder = trim($folder, '/');
        $disk = Storage::disk('public');

        if (!$disk->exists($folder)) {
            $disk->makeDirectory($folder);
        }

        $tempPath = $uploadedFile->getRealPath();
        $info = $tempPath ? @getimagesize($tempPath) : false;
        $mime = is_array($info) ? ($info['mime'] ?? '') : '';

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $ext = $extMap[$mime] ?? null;
        if (!$ext) {
            // Fallback aman ke Laravel store dengan ekstensi tervalidasi
            return $uploadedFile->store($folder, 'public');
        }

        $fileName = time() . '_' . Str::random(12) . '.' . $ext;
        $relativePath = $folder . '/' . $fileName;
        $absolutePath = $disk->path($relativePath);

        try {
            if ($mime === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
                $image = @imagecreatefromjpeg($tempPath);
                if ($image) {
                    imagejpeg($image, $absolutePath, $quality);
                    imagedestroy($image);
                    return $relativePath;
                }
            } elseif ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
                $image = @imagecreatefrompng($tempPath);
                if ($image) {
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    $pngQuality = (int) round(9 - (($quality / 100) * 9));
                    imagepng($image, $absolutePath, max(0, min(9, $pngQuality)));
                    imagedestroy($image);
                    return $relativePath;
                }
            } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp') && function_exists('imagewebp')) {
                $image = @imagecreatefromwebp($tempPath);
                if ($image) {
                    imagewebp($image, $absolutePath, $quality);
                    imagedestroy($image);
                    return $relativePath;
                }
            }
        } catch (\Throwable $e) {
            // Jatuh ke penyimpanan standar bila kompresi gagal
        }

        return $uploadedFile->storeAs($folder, $fileName, 'public');
    }

    /**
     * Validasi URL eksternal agar hanya menerima skema http/https.
     */
    public static function safeHttpUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        $trimmed = trim($url);
        if (!filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return null;
        }
        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
    }

    /**
     * Netralkan potensi formula injection pada ekspor Excel/CSV.
     */
    public static function sanitizeSpreadsheetCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }
        return $str;
    }
}
