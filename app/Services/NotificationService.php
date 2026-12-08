<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\NotificationType;
use App\Repositories\NotificationRepository;

final class NotificationService
{
    public function __construct(
        private readonly NotificationRepository $notifications = new NotificationRepository(),
    ) {
    }

    public function notify(int $recipientId, int $actorId, ?NotificationType $type, ?int $postId = null): void
    {
        if ($type === null || $recipientId === $actorId) {
            return;
        }
        $this->notifications->create($recipientId, $actorId, $type, $postId);
    }

    public function markAllRead(int $userId): void
    {
        $this->notifications->markAllRead($userId);
    }
}
