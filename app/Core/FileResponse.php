<?php

declare(strict_types=1);

namespace App\Core;

final class FileResponse
{
    public function __construct(
        private readonly string $mime,
        private readonly string $bytes,
        private readonly string $etag,
    ) {
    }

    public function send(): void
    {
        header('Content-Type: ' . $this->mime);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=31536000, immutable');
        header('ETag: "' . $this->etag . '"');
        if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === '"' . $this->etag . '"') {
            http_response_code(304);
            return;
        }
        header('Content-Length: ' . strlen($this->bytes));
        echo $this->bytes;
    }
}
