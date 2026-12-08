<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Mute extends UserRelation
{
    public static function table(): string
    {
        return 'mutes';
    }

    public static function notificationType(): ?NotificationType
    {
        return null;
    }
}
