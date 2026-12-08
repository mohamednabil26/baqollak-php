<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\UserRelation;
use InvalidArgumentException;
use PDO;

final class RelationRepository extends BaseRepository
{
    private string $table;

    public function __construct(private readonly string $model, ?PDO $db = null)
    {
        if (!is_subclass_of($model, UserRelation::class)) {
            throw new InvalidArgumentException($model . ' is not a user relation');
        }
        parent::__construct($db);
        $this->table = $model::table();
    }

    public function exists(int $userId, int $targetId): bool
    {
        return (bool) $this->value("SELECT 1 FROM {$this->table} WHERE user_id = ? AND target_id = ?", [$userId, $targetId]);
    }

    public function add(int $userId, int $targetId): bool
    {
        return $this->run(
            "INSERT IGNORE INTO {$this->table} (user_id, target_id, created_at) VALUES (?, ?, UTC_TIMESTAMP())",
            [$userId, $targetId]
        )->rowCount() > 0;
    }

    public function remove(int $userId, int $targetId): void
    {
        $this->run("DELETE FROM {$this->table} WHERE user_id = ? AND target_id = ?", [$userId, $targetId]);
    }

    public function all(): array
    {
        return array_map(fn (array $r) => $this->model::fromRow($r), $this->rows("SELECT * FROM {$this->table} ORDER BY created_at"));
    }

    public function involving(int $userId): array
    {
        $rows = $this->rows("SELECT * FROM {$this->table} WHERE user_id = ? OR target_id = ?", [$userId, $userId]);
        return array_map(fn (array $r) => $this->model::fromRow($r), $rows);
    }

    public function targetsOf(int $userId): array
    {
        return array_map('strval', $this->run(
            "SELECT target_id FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        )->fetchAll(PDO::FETCH_COLUMN));
    }
}
