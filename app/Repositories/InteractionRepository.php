<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\PostInteraction;
use InvalidArgumentException;
use PDO;

final class InteractionRepository extends BaseRepository
{
    private string $table;

    public function __construct(private readonly string $model, ?PDO $db = null)
    {
        if (!is_subclass_of($model, PostInteraction::class)) {
            throw new InvalidArgumentException($model . ' is not a post interaction');
        }
        parent::__construct($db);
        $this->table = $model::table();
    }

    public function exists(int $userId, int $postId): bool
    {
        return (bool) $this->value("SELECT 1 FROM {$this->table} WHERE user_id = ? AND post_id = ?", [$userId, $postId]);
    }

    public function add(int $userId, int $postId): void
    {
        $this->run("INSERT IGNORE INTO {$this->table} (user_id, post_id, created_at) VALUES (?, ?, UTC_TIMESTAMP())", [$userId, $postId]);
    }

    public function remove(int $userId, int $postId): void
    {
        $this->run("DELETE FROM {$this->table} WHERE user_id = ? AND post_id = ?", [$userId, $postId]);
    }

    public function forPosts(array $postIds): array
    {
        if (!$postIds) return [];
        $rows = $this->rows(
            "SELECT * FROM {$this->table} WHERE post_id IN (" . self::placeholders($postIds) . ') ORDER BY created_at',
            array_values($postIds)
        );
        return array_map(fn (array $r) => $this->model::fromRow($r), $rows);
    }

    public function postIdsOf(int $userId): array
    {
        return array_map('intval', $this->run(
            "SELECT post_id FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        )->fetchAll(PDO::FETCH_COLUMN));
    }
}
