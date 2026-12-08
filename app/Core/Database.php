<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = self::connect();
            if (App::config('auto_install')) {
                (new Installer(self::$pdo))->ensureInstalled();
            }
        }
        return self::$pdo;
    }

    private static function connect(): PDO
    {
        $db = App::config('db');
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $server = sprintf('mysql:host=%s;port=%d;charset=%s', $db['host'], $db['port'], $db['charset']);
        try {
            $pdo = new PDO($server . ';dbname=' . $db['name'], $db['user'], $db['pass'], $options);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1049 || !App::config('auto_install')) {
                throw new HttpException(500, 'Could not connect to the database. Check app/config.php.');
            }
            $pdo = new PDO($server, $db['user'], $db['pass'], $options);
            $pdo->exec(sprintf('CREATE DATABASE `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci', $db['name']));
            $pdo->exec(sprintf('USE `%s`', $db['name']));
        }
        $pdo->exec("SET time_zone = '+00:00'");
        return $pdo;
    }
}
