<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Notifiable;

abstract class UserRelation extends BaseModel implements Notifiable
{
    protected int $userId = 0;
    protected int $targetId = 0;

    abstract public static function table(): string;

    public static function fromRow(array $row): static
    {
        $relation = new static();
        $relation->id = (int) $row['id'];
        $relation->userId = (int) $row['user_id'];
        $relation->targetId = (int) $row['target_id'];
        $relation->createdAt = self::toMillis($row['created_at']);
        return $relation;
    }

    public function toArray(): array
    {
        return ['user' => (string) $this->userId, 'target' => (string) $this->targetId];
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getTargetId(): int
    {
        return $this->targetId;
    }
}
