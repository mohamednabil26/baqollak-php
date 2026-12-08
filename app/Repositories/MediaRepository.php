<?php

declare(strict_types=1);

namespace App\Repositories;

final class MediaRepository extends BaseRepository
{
    public function create(string $id, string $mime, string $bytes): void
    {
        $this->run('INSERT INTO media (id, mime, data, created_at) VALUES (?, ?, ?, UTC_TIMESTAMP())', [$id, $mime, $bytes]);
    }

    public function find(string $id): ?array
    {
        $rows = $this->rows('SELECT mime, data FROM media WHERE id = ?', [$id]);
        return $rows[0] ?? null;
    }

    public function delete(string $id): void
    {
        $this->run('DELETE FROM media WHERE id = ?', [$id]);
    }
}
