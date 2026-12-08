<?php

declare(strict_types=1);

namespace App\Repositories;

final class LoginAttemptRepository extends BaseRepository
{
    public function recentCount(string $key, int $minutes): int
    {
        return (int) $this->value(
            'SELECT COUNT(*) FROM login_attempts WHERE attempt_key = ? AND created_at > UTC_TIMESTAMP() - INTERVAL ? MINUTE',
            [$key, $minutes]
        );
    }

    public function record(string $key): void
    {
        $this->run('INSERT INTO login_attempts (attempt_key, created_at) VALUES (?, UTC_TIMESTAMP())', [$key]);
    }

    public function clear(string $key): void
    {
        $this->run('DELETE FROM login_attempts WHERE attempt_key = ? OR created_at < UTC_TIMESTAMP() - INTERVAL 1 DAY', [$key]);
    }
}
