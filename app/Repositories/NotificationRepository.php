<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\NotificationType;
use App\Models\Notification;

final class NotificationRepository extends BaseRepository
{
    public function create(int $recipientId, int $actorId, NotificationType $type, ?int $postId): void
    {
        $this->run(
            'INSERT INTO notifications (recipient_id, actor_id, type, post_id, created_at) VALUES (?, ?, ?, ?, UTC_TIMESTAMP())',
            [$recipientId, $actorId, $type->value, $postId]
        );
    }

    public function forRecipient(int $recipientId, int $limit = 200): array
    {
        $rows = $this->rows(
            'SELECT * FROM notifications WHERE recipient_id = ? ORDER BY created_at DESC, id DESC LIMIT ' . max(1, $limit),
            [$recipientId]
        );
        return array_map(fn (array $r) => Notification::fromRow($r), $rows);
    }

    public function markAllRead(int $recipientId): void
    {
        $this->run('UPDATE notifications SET is_read = 1 WHERE recipient_id = ? AND is_read = 0', [$recipientId]);
    }
}
