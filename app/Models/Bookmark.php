<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Bookmark extends PostInteraction
{
    public static function table(): string
    {
        return 'bookmarks';
    }

    public static function notificationType(): ?NotificationType
    {
        return null;
    }
}
