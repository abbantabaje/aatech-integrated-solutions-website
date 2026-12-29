<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Secure file upload handling with MIME sniffing, extension checks and
 * image re-encoding to strip embedded payloads.
 */
final class Uploader
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    private const VIDEO_MIMES = [
        'video/mp4'       => 'mp4',
        'video/webm'      => 'webm',
        'video/quicktime' => 'mov',
    ];

    /**
     * Handle an uploaded image. Returns the stored relative path.
     *
     * @throws \RuntimeException on any validation failure.
     */
    public static function image(array $file, string $folder): string
    {
        self::assertUploaded($file);

        if ($file['size'] > UPLOAD_MAX_MB * 1024 * 1024) {
            throw new \RuntimeException('Image exceeds the maximum size of ' . UPLOAD_MAX_MB . 'MB.');
        }

        $mime = self::detectMime($file['tmp_name']);
        if (!isset(self::IMAGE_MIMES[$mime])) {
            throw new \RuntimeException('Unsupported image type. Allowed: JPG, PNG, GIF, WEBP.');
        }

        $extension = self::IMAGE_MIMES[$mime];
        $relative  = $folder . '/' . self::uniqueName($extension);
        $absolute  = self::ensureDir($folder) . '/' . basename($relative);

        // Re-encode raster images with GD when available to strip metadata/payloads.
        if (function_exists('imagecreatefromstring') && $mime !== 'image/gif') {
            if (self::reencodeImage($file['tmp_name'], $absolute, $mime)) {
                return $relative;
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $absolute)) {
            throw new \RuntimeException('Failed to store the uploaded image.');
        }

        @chmod($absolute, 0644);
        return $relative;
    }

    /**
     * Handle an uploaded video file. Returns the stored relative path.
     */
    public static function video(array $file, string $folder): string
    {
        self::assertUploaded($file);

        if ($file['size'] > UPLOAD_MAX_MB * 1024 * 1024) {
            throw new \RuntimeException('Video exceeds the maximum size of ' . UPLOAD_MAX_MB . 'MB.');
        }

        $mime = self::detectMime($file['tmp_name']);
        if (!isset(self::VIDEO_MIMES[$mime])) {
            throw new \RuntimeException('Unsupported video type. Allowed: MP4, WEBM, MOV.');
        }

        $extension = self::VIDEO_MIMES[$mime];
        $relative  = $folder . '/' . self::uniqueName($extension);
        $absolute  = self::ensureDir($folder) . '/' . basename($relative);

        if (!move_uploaded_file($file['tmp_name'], $absolute)) {
            throw new \RuntimeException('Failed to store the uploaded video.');
        }

        @chmod($absolute, 0644);
        return $relative;
    }

    public static function remove(?string $relative): void
    {
        if (!$relative || preg_match('#^https?://#i', $relative)) {
            return;
        }
        $path = UPLOAD_PATH . '/' . ltrim($relative, '/');
        $real = realpath($path);
        $root = realpath(UPLOAD_PATH);
        if ($real && $root && str_starts_with($real, $root) && is_file($real)) {
            @unlink($real);
        }
    }

    private static function assertUploaded(array $file): void
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('Invalid upload.');
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new \RuntimeException('No file was uploaded.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload failed (code ' . $file['error'] . ').');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('Invalid upload source.');
        }
    }

    private static function detectMime(string $path): string
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            return 'application/octet-stream';
        }
        $mime = finfo_file($finfo, $path);
        finfo_close($finfo);
        return $mime ?: 'application/octet-stream';
    }

    private static function uniqueName(string $extension): string
    {
        return date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
    }

    private static function ensureDir(string $folder): string
    {
        $folder = trim(str_replace(['..', '\\'], '', $folder), '/');
        $dir = UPLOAD_PATH . '/' . $folder;
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private static function reencodeImage(string $source, string $destination, string $mime): bool
    {
        $data = @file_get_contents($source);
        if ($data === false) {
            return false;
        }
        $image = @imagecreatefromstring($data);
        if ($image === false) {
            return false;
        }

        $ok = match ($mime) {
            'image/jpeg' => imagejpeg($image, $destination, 88),
            'image/png'  => imagepng($image, $destination, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($image, $destination, 88) : false,
            default      => false,
        };

        imagedestroy($image);
        return (bool) $ok;
    }
}
