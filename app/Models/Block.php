<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Block extends UserRelation
{
    public static function table(): string
    {
        return 'blocks';
    }

    public static function notificationType(): ?NotificationType
    {
        return null;
    }
}
