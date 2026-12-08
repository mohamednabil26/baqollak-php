<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;

final class UploadService
{
    private const TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    public function storeDataUrl(string $dataUrl): string
    {
        if (!preg_match('#^data:image/(jpeg|png|gif|webp);base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) {
            throw HttpException::badRequest('Only JPG, PNG, GIF or WEBP images are allowed.');
        }
        $bytes = base64_decode($m[2], true);
        if ($bytes === false || $bytes === '') {
            throw HttpException::badRequest("Couldn't read that image.");
        }
        if (strlen($bytes) > (int) App::config('max_image_bytes')) {
            throw HttpException::badRequest('That image is too big — try a smaller one.');
        }
        $info = @getimagesizefromstring($bytes);
        $extension = $info ? (self::TYPES[$info[2]] ?? null) : null;
        if ($extension === null) {
            throw HttpException::badRequest('That file is not a valid image.');
        }
        $dir = App::config('upload_dir');
        if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
            throw new HttpException(500, 'Upload folder is not writable.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        if (file_put_contents($dir . '/' . $name, $bytes) === false) {
            throw new HttpException(500, "Couldn't save the image.");
        }
        return rtrim(App::config('upload_url'), '/') . '/' . $name;
    }

    public function delete(?string $publicPath): void
    {
        $prefix = rtrim(App::config('upload_url'), '/') . '/';
        if ($publicPath === null || !str_starts_with($publicPath, $prefix)) {
            return;
        }
        $name = basename($publicPath);
        $file = App::config('upload_dir') . '/' . $name;
        if (preg_match('/^[a-f0-9]{32}\.(jpg|png|gif|webp)$/', $name) && is_file($file)) {
            @unlink($file);
        }
    }
}
