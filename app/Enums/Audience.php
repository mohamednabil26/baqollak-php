<?php

declare(strict_types=1);

namespace App\Enums;

enum Audience: string
{
    case Public = 'public';
    case Followers = 'followers';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Everyone',
            self::Followers => 'Followers only',
        };
    }
}
