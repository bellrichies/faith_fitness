<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use PDO;
use PDOStatement;
use Throwable;

final class Database
{
    private ?PDO $connection = null;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        private readonly array $config,
        private readonly Logger $logger
    ) {
    }

    public function connection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $this->config['host'],
            $this->config['port'],
            $this->config['database'],
            $this->config['charset'] ?? 'utf8mb4'
        );

        $this->connection = new PDO($dsn, (string) $this->config['username'], (string) $this->config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $this->logger->info('Database connection established.');

        return $this->connection;
    }

    /**
     * @param array<string|int, mixed> $bindings
     */
    public function query(string $sql, array $bindings = []): PDOStatement
    {
        $statement = $this->connection()->prepare($sql);
        $statement->execute($bindings);

        return $statement;
    }

    /**
     * @param array<string|int, mixed> $bindings
     */
    public function selectOne(string $sql, array $bindings = []): ?array
    {
        $result = $this->query($sql, $bindings)->fetch();

        return $result === false ? null : $result;
    }

    /**
     * @param array<string|int, mixed> $bindings
     * @return array<int, array<string, mixed>>
     */
    public function select(string $sql, array $bindings = []): array
    {
        return $this->query($sql, $bindings)->fetchAll();
    }

    /**
     * @param array<string|int, mixed> $bindings
     */
    public function statement(string $sql, array $bindings = []): bool
    {
        return $this->query($sql, $bindings)->rowCount() >= 0;
    }

    /**
     * @param array<string|int, mixed> $bindings
     */
    public function affectingStatement(string $sql, array $bindings = []): int
    {
        return $this->query($sql, $bindings)->rowCount();
    }

    public function lastInsertId(): string|false
    {
        return $this->connection()->lastInsertId();
    }

    public function beginTransaction(): bool
    {
        return $this->connection()->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->connection()->commit();
    }

    public function rollback(): bool
    {
        return $this->connection()->rollBack();
    }

    /**
     * Execute a callable inside a database transaction.
     * Rolls back automatically on exception.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function transaction(callable $callback): mixed
    {
        $this->beginTransaction();

        try {
            $result = $callback();
            $this->commit();

            return $result;
        } catch (Throwable $e) {
            $this->rollback();
            throw $e;
        }
    }

    public function inTransaction(): bool
    {
        return $this->connection()->inTransaction();
    }
}
