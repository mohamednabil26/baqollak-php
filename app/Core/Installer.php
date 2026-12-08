<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use Throwable;

final class Installer
{
    private const LOCK = 'baqollak_install';

    public function __construct(private readonly PDO $db)
    {
    }

    public function ensureInstalled(): void
    {
        if ($this->isReady()) {
            return;
        }
        $locked = $this->lock();
        try {
            if (!$this->tableExists('media')) {
                $this->runSchema();
            }
            if ($this->needsSeed()) {
                (new DemoSeeder($this->db))->run();
            }
        } finally {
            if ($locked) {
                $this->unlock();
            }
        }
    }

    private function isReady(): bool
    {
        return $this->tableExists('media') && !$this->needsSeed();
    }

    private function needsSeed(): bool
    {
        return App::config('seed_demo_data') && (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0;
    }

    private function tableExists(string $table): bool
    {
        return (bool) $this->db->query("SHOW TABLES LIKE " . $this->db->quote($table))->fetchColumn();
    }

    private function runSchema(): void
    {
        $sql = file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql');
        foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $statement) {
            if (trim($statement) === '') {
                continue;
            }
            try {
                $this->db->exec($statement);
            } catch (PDOException $e) {
                if (!in_array((int) ($e->errorInfo[1] ?? 0), [1050, 1061, 1826], true)) {
                    throw $e;
                }
            }
        }
    }

    private function lock(): bool
    {
        try {
            return (int) $this->db->query("SELECT GET_LOCK('" . self::LOCK . "', 20)")->fetchColumn() === 1;
        } catch (Throwable) {
            return false;
        }
    }

    private function unlock(): void
    {
        try {
            $this->db->query("SELECT RELEASE_LOCK('" . self::LOCK . "')");
        } catch (Throwable) {
        }
    }
}
