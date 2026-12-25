<?php

declare(strict_types=1);

namespace theedit\shared\configuration;

use PDO;
use theedit\shared\business\OperationRejectedException;
use theedit\shared\data\Database;

/** First-time setup: creates the database and imports schema.sql and seed.sql. */
final readonly class DatabaseInstaller
{
    public function __construct(private AppConfiguration $configuration)
    {
    }

    /** Refuses to touch a database that already contains users. */
    public function install(bool $withDemoContent = true): void
    {
        $name = $this->configuration->get('DB_NAME', 'the_edit');
        if (preg_match('/^[A-Za-z0-9_]+$/', $name) !== 1) {
            throw new OperationRejectedException('DB_NAME may only contain letters, digits and underscores.');
        }

        $connection = new PDO(
            sprintf(
                'mysql:host=%s;port=%d;charset=utf8mb4',
                $this->configuration->get('DB_HOST', '127.0.0.1'),
                (int) $this->configuration->get('DB_PORT', '3306'),
            ),
            $this->configuration->get('DB_USER', 'root'),
            $this->configuration->get('DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
        $connection->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $connection->exec("USE `$name`");
        $hasTables = $connection->query("SHOW TABLES LIKE 'users'")->fetch() !== false;
        if ($hasTables && (int) $connection->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
            throw new OperationRejectedException("The database \"$name\" already contains data, so nothing was changed.");
        }

        $directory = $this->configuration->rootDirectory . '/database';
        $this->import($connection, $directory . '/schema.sql');
        if ($withDemoContent) {
            $this->import($connection, $directory . '/seed.sql');
        }
    }

    private function import(PDO $connection, string $file): void
    {
        $statement = $connection->query((string) file_get_contents($file));
        // Walking through all results reports an error in any statement, not only in the first.
        while ($statement !== false && $statement->nextRowset()) {
            continue;
        }
    }
}
