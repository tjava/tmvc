<?php
declare(strict_types=1);

namespace Core;

use PDO;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $default = (string) Config::get('database.default', 'mysql');
        $connections = Config::get('database.connections', []);
        if (! is_array($connections) || ! isset($connections[$default])) {
            throw new RuntimeException("Database connection {$default} is not configured");
        }

        $config = $connections[$default];
        if (! is_array($config)) {
            throw new RuntimeException("Database connection {$default} must be an array");
        }

        self::$connection = new PDO(
            self::dsn($config),
            (string) ($config['username'] ?? ''),
            (string) ($config['password'] ?? ''),
            $config['options'] ?? []
        );

        self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return self::$connection;
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function dsn(array $config): string
    {
        return match ($config['driver'] ?? null) {
            'mysql' => sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'] ?? '127.0.0.1',
                $config['port'] ?? 3306,
                $config['database'] ?? '',
                $config['charset'] ?? 'utf8mb4'
            ),
            'pgsql' => sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                $config['host'] ?? '127.0.0.1',
                $config['port'] ?? 5432,
                $config['database'] ?? ''
            ),
            'sqlite' => 'sqlite:' . ($config['database'] ?? ':memory:'),
            default => throw new RuntimeException('Unsupported database driver: ' . (string) ($config['driver'] ?? 'null')),
        };
    }
}
