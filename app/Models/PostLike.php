<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class PostLike extends PostInteraction
{
    public static function table(): string
    {
        return 'post_likes';
    }

    public static function notificationType(): ?NotificationType
    {
        return NotificationType::Like;
    }
}
