<?php

declare(strict_types=1);

namespace theedit\shared\data;

use PDO;
use PDOException;
use PDOStatement;
use Throwable;

/** Thin wrapper around PDO: prepared statements, lazy connection and transactions. */
class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $name,
        private readonly string $user,
        private readonly string $password,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function connection(): PDO
    {
        if ($this->pdo === null) {
            try {
                $this->pdo = new PDO(
                    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $this->host, $this->port, $this->name),
                    $this->user,
                    $this->password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ],
                );
            } catch (PDOException $exception) {
                throw new DatabaseUnavailableException('The database is not reachable.', 0, $exception);
            }
        }

        return $this->pdo;
    }

    /** @param array<string, scalar|null> $parameters */
    public function run(string $sql, array $parameters = []): PDOStatement
    {
        try {
            $statement = $this->connection()->prepare($sql);
            foreach ($parameters as $name => $value) {
                $type = match (true) {
                    is_int($value) => PDO::PARAM_INT,
                    $value === null => PDO::PARAM_NULL,
                    default => PDO::PARAM_STR,
                };
                $statement->bindValue($name, $value, $type);
            }
            $statement->execute();

            return $statement;
        } catch (PDOException $exception) {
            // 42S02: the database exists but the schema was not imported yet.
            if ($exception->getCode() === '42S02') {
                throw new DatabaseUnavailableException('The database tables are missing.', 0, $exception);
            }
            if ($exception->getCode() === '23000') {
                throw new ConstraintViolationException('A stored record conflicts with this change.', 0, $exception);
            }
            throw new PersistenceException('The information could not be stored or read.', 0, $exception);
        }
    }

    /**
     * @param array<string, scalar|null> $parameters
     * @return array<string, mixed>|null
     */
    public function fetchOne(string $sql, array $parameters = []): ?array
    {
        $row = $this->run($sql, $parameters)->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array<string, scalar|null> $parameters
     * @return list<array<string, mixed>>
     */
    public function fetchAll(string $sql, array $parameters = []): array
    {
        return $this->run($sql, $parameters)->fetchAll();
    }

    /** @param array<string, scalar|null> $parameters */
    public function insert(string $sql, array $parameters): int
    {
        $this->run($sql, $parameters);

        return (int) $this->connection()->lastInsertId();
    }

    /**
     * Runs the callback atomically. Nested calls join the outer transaction.
     *
     * @template T
     * @param callable(): T $work
     * @return T
     */
    public function transactional(callable $work): mixed
    {
        $connection = $this->connection();
        if ($connection->inTransaction()) {
            return $work();
        }

        $connection->beginTransaction();
        try {
            $result = $work();
            $connection->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }
    }
}
