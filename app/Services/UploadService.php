<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Core\HttpException;
use App\Repositories\MediaRepository;

final class UploadService
{
    private const MEDIA_PREFIX = 'api/index.php?r=/media/';

    private const TYPES = [
        IMAGETYPE_JPEG => 'image/jpeg',
        IMAGETYPE_PNG => 'image/png',
        IMAGETYPE_GIF => 'image/gif',
        IMAGETYPE_WEBP => 'image/webp',
    ];

    public function __construct(private readonly MediaRepository $media = new MediaRepository())
    {
    }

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
        $mime = $info ? (self::TYPES[$info[2]] ?? null) : null;
        if ($mime === null) {
            throw HttpException::badRequest('That file is not a valid image.');
        }
        $key = bin2hex(random_bytes(16));
        $this->media->create($key, $mime, $bytes);
        return self::MEDIA_PREFIX . $key;
    }

    public function delete(?string $publicPath): void
    {
        if ($publicPath === null) {
            return;
        }
        if (str_starts_with($publicPath, self::MEDIA_PREFIX)) {
            $key = substr($publicPath, strlen(self::MEDIA_PREFIX));
            if (preg_match('/^[a-f0-9]{32}$/', $key)) {
                $this->media->delete($key);
            }
            return;
        }
        $prefix = rtrim(App::config('upload_url'), '/') . '/';
        $name = basename($publicPath);
        $file = App::config('upload_dir') . '/' . $name;
        if (str_starts_with($publicPath, $prefix) && preg_match('/^[a-f0-9]{32}\.(jpg|png|gif|webp)$/', $name) && is_file($file)) {
            @unlink($file);
        }
    }
}
