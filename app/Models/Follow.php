<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Follow extends UserRelation
{
    public static function table(): string
    {
        return 'follows';
    }

    public static function notificationType(): ?NotificationType
    {
        return NotificationType::Follow;
    }
}
