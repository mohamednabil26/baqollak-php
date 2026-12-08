<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Repositories\LoginAttemptRepository;

final class LoginThrottle
{
    public const MAX_FAILURES = 5;
    public const WINDOW_MINUTES = 15;

    private string $key;

    public function __construct(
        string $login,
        private readonly LoginAttemptRepository $attempts = new LoginAttemptRepository(),
    ) {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'cli');
        $this->key = substr($ip . '|' . strtolower(trim($login)), 0, 190);
    }

    public function ensureAllowed(): void
    {
        if ($this->attempts->recentCount($this->key, self::WINDOW_MINUTES) >= self::MAX_FAILURES) {
            throw new HttpException(429, 'Too many failed attempts for this account. Please wait 15 minutes and try again.');
        }
    }

    public function fail(): void
    {
        $this->attempts->record($this->key);
    }

    public function succeed(): void
    {
        $this->attempts->clear($this->key);
    }
}
