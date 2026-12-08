<?php

declare(strict_types=1);

namespace App\Models;

final class PollOption extends BaseModel
{
    private int $pollId = 0;
    private string $text = '';
    private int $position = 0;

    public static function fromRow(array $row): static
    {
        $option = new self();
        $option->id = (int) $row['id'];
        $option->pollId = (int) $row['poll_id'];
        $option->text = $row['text'];
        $option->position = (int) $row['position'];
        return $option;
    }

    public function toArray(): array
    {
        return ['id' => (string) $this->id, 'text' => $this->text, 'position' => $this->position];
    }

    public function getPollId(): int
    {
        return $this->pollId;
    }

    public function getText(): string
    {
        return $this->text;
    }
}
