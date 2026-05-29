<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use PDO;
use PDOStatement;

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
}
