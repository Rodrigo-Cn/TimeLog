<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;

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

    public function getConnection()
    {
        return $this->connection;
    }

    public function query(string $query)
    {
        $statement = $this->connection->prepare($query);
        $statement->execute();
        return $statement;
    }
}