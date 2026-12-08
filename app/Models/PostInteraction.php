<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Notifiable;

abstract class PostInteraction extends BaseModel implements Notifiable
{
    protected int $userId = 0;
    protected int $postId = 0;

    abstract public static function table(): string;

    public static function fromRow(array $row): static
    {
        $interaction = new static();
        $interaction->id = (int) $row['id'];
        $interaction->userId = (int) $row['user_id'];
        $interaction->postId = (int) $row['post_id'];
        $interaction->createdAt = self::toMillis($row['created_at']);
        return $interaction;
    }

    public function toArray(): array
    {
        return ['user' => (string) $this->userId, 'post' => (string) $this->postId, 'at' => $this->createdAt];
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getPostId(): int
    {
        return $this->postId;
    }
}
