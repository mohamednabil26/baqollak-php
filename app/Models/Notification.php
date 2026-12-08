<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationType;

final class Notification extends BaseModel
{
    private int $recipientId = 0;
    private int $actorId = 0;
    private NotificationType $type = NotificationType::Like;
    private ?int $postId = null;
    private bool $read = false;

    public static function fromRow(array $row): static
    {
        $notification = new self();
        $notification->id = (int) $row['id'];
        $notification->recipientId = (int) $row['recipient_id'];
        $notification->actorId = (int) $row['actor_id'];
        $notification->type = NotificationType::from($row['type']);
        $notification->postId = $row['post_id'] === null ? null : (int) $row['post_id'];
        $notification->read = (bool) $row['is_read'];
        $notification->createdAt = self::toMillis($row['created_at']);
        return $notification;
    }

    public function toArray(): array
    {
        return [
            'id' => (string) $this->id,
            'to' => (string) $this->recipientId,
            'from' => (string) $this->actorId,
            'type' => $this->type->value,
            'message' => $this->type->message(),
            'postId' => self::idOrNull($this->postId),
            'at' => $this->createdAt,
            'read' => $this->read,
        ];
    }

    public function getActorId(): int
    {
        return $this->actorId;
    }
}
