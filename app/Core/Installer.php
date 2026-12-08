<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

final class Installer
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function ensureInstalled(): void
    {
        $exists = $this->db->query("SHOW TABLES LIKE 'login_attempts'")->fetchColumn();
        if (!$exists) {
            $this->runSchema();
        }
        if (App::config('seed_demo_data') && (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
            (new DemoSeeder($this->db))->run();
        }
    }

    private function runSchema(): void
    {
        $sql = file_get_contents(dirname(__DIR__, 2) . '/database/schema.sql');
        foreach (preg_split('/;\s*(\r?\n|$)/', $sql) as $statement) {
            if (trim($statement) !== '') {
                $this->db->exec($statement);
            }
        }
    }
}
