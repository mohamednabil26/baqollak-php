<?php

declare(strict_types=1);

namespace App\Models;

final class Poll extends BaseModel
{
    public const MIN_OPTIONS = 2;
    public const MAX_OPTIONS = 4;
    public const MAX_OPTION_LENGTH = 25;
    public const DURATION_HOURS = 24;

    private int $postId = 0;
    private int $endsAt = 0;
    private array $options = [];
    private array $votes = [];

    public static function fromRow(array $row): static
    {
        $poll = new self();
        $poll->id = (int) $row['id'];
        $poll->postId = (int) $row['post_id'];
        $poll->endsAt = self::toMillis($row['ends_at']);
        return $poll;
    }

    public function addOption(PollOption $option): void
    {
        $this->options[] = $option;
    }

    public function addVote(int $userId, int $optionId): void
    {
        foreach ($this->options as $index => $option) {
            if ($option->getId() === $optionId) {
                $this->votes[(string) $userId] = $index;
            }
        }
    }

    public function isOpen(): bool
    {
        return $this->endsAt > time() * 1000;
    }

    public function optionAt(int $index): ?PollOption
    {
        return $this->options[$index] ?? null;
    }

    public function toArray(): array
    {
        return [
            'options' => array_map(fn (PollOption $o) => $o->getText(), $this->options),
            'votes' => (object) $this->votes,
            'endsAt' => $this->endsAt,
        ];
    }

    public function getPostId(): int
    {
        return $this->postId;
    }
}
