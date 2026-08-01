<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOStatement;

class Database
{
    private PDO $connection;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';

        $dsn = sprintf(
            '%s:host=%s;dbname=%s;port=%s',
            $config['driver'],
            $config['host'],
            $config['dbname'],
            $config['port']
        );

        $this->connection = new PDO(
            $dsn,
            $config['username'],
            $config['password']
        );
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    public function prepare(string $query): PDOStatement
    {
        return $this->connection->prepare($query);
    }

    public function query(string $query, array $bindings = []): PDOStatement
    {
        $statement = $this->prepare($query);

        $statement->execute($bindings);

        return $statement;
    }

    public function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }
}