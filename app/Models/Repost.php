<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Repost extends PostInteraction
{
    public static function table(): string
    {
        return 'reposts';
    }

    public static function notificationType(): ?NotificationType
    {
        return NotificationType::Repost;
    }
}
