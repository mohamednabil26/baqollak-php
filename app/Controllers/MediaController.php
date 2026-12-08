<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\FileResponse;
use App\Core\HttpException;
use App\Core\Request;
use App\Repositories\MediaRepository;

final class MediaController
{
    public function show(Request $request, string $key): FileResponse
    {
        $media = (new MediaRepository())->find($key);
        if ($media === null) {
            throw HttpException::notFound('Image not found');
        }
        return new FileResponse($media['mime'], $media['data'], $key);
    }
}
