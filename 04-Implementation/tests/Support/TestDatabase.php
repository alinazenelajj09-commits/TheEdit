<?php

declare(strict_types=1);

namespace theedit\tests\Support;

use PDO;
use RuntimeException;
use theedit\shared\configuration\AppConfiguration;
use theedit\shared\configuration\DatabaseInstaller;

/**
 * The dedicated test database: DB_TEST_NAME, or DB_NAME followed by "_test".
 * It is emptied before every test, so any other name is refused.
 */
final class TestDatabase
{
    private static ?AppConfiguration $configuration = null;

    public static function requireTestName(string $name): string
    {
        if (preg_match('/^[A-Za-z0-9_]+_test$/', $name) !== 1) {
            throw new RuntimeException("Tests may only use a database whose name ends in \"_test\", not \"$name\".");
        }

        return $name;
    }

    /** Creates the schema once per run and returns settings that point to the test database. */
    public static function configuration(): AppConfiguration
    {
        if (self::$configuration === null) {
            $root = dirname(__DIR__, 2);
            $settings = AppConfiguration::load($root);
            $name = self::requireTestName(
                $settings->get('DB_TEST_NAME', $settings->get('DB_NAME', 'the_edit') . '_test'),
            );
            $values = ['APP_ENV' => 'local', 'DB_NAME' => $name];
            foreach (['DB_HOST' => '127.0.0.1', 'DB_PORT' => '3306', 'DB_USER' => 'root', 'DB_PASSWORD' => ''] as $key => $default) {
                $values[$key] = $settings->get($key, $default);
            }
            // A DB_NAME from the environment would win over the value above.
            putenv('DB_NAME=' . $name);
            $configuration = new AppConfiguration($values, $root);

            $connection = self::connect($configuration);
            $connection->exec("DROP DATABASE IF EXISTS `$name`");
            (new DatabaseInstaller($configuration))->install(false);
            self::$configuration = $configuration;
        }

        return self::$configuration;
    }

    public static function empty(PDO $connection): void
    {
        self::requireTestName((string) $connection->query('SELECT DATABASE()')->fetchColumn());
        $connection->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($connection->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
            $connection->exec("TRUNCATE TABLE `$table`");
        }
        $connection->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    private static function connect(AppConfiguration $configuration): PDO
    {
        return new PDO(
            sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $configuration->get('DB_HOST'), (int) $configuration->get('DB_PORT')),
            $configuration->get('DB_USER'),
            $configuration->get('DB_PASSWORD'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
    }
}
