<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Enums\NotificationType;

interface Notifiable
{
    public static function notificationType(): ?NotificationType;
}
