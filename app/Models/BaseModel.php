<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Arrayable;

abstract class BaseModel implements Arrayable
{
    protected int $id = 0;
    protected int $createdAt = 0;

    abstract public static function fromRow(array $row): static;

    public function getId(): int
    {
        return $this->id;
    }

    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }

    protected static function toMillis(?string $datetime): int
    {
        return $datetime ? strtotime($datetime . ' UTC') * 1000 : 0;
    }

    protected static function idOrNull(mixed $value): ?string
    {
        return $value === null ? null : (string) $value;
    }
}
