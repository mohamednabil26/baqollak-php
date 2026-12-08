<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Services\NotificationService;

final class NotificationController extends BaseController
{
    public function markRead(Request $request): array
    {
        (new NotificationService())->markAllRead($this->user()->getId());
        return $this->state();
    }
}
