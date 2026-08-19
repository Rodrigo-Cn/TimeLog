<?php

namespace App\Models;

use Core\Database\Database;
use PDO;

class Model
{
    protected static string $table = '';
    protected static array $fillable = [];

    protected array $values = [];
    protected string $query = '';
    protected array $bindings = [];

    private Database $database;

    public function __construct(array $values = [])
    {
        $this->database = new Database();
        $this->loadFrom($values);
    }

    public function loadFrom(array $values): void
    {
        foreach ($values as $key => $value) {
            $this->$key = $value;
        }
    }

    public function __set(string $key, mixed $value): void
    {
        $this->values[$key] = $value;
    }

    public function __get(string $key): mixed
    {
        return $this->values[$key] ?? null;
    }

    public function select(string $columns = '*'): static
    {
        $this->query = "SELECT {$columns} FROM " . static::$table;

        return $this;
    }

    public function insert(): int
    {
        $columns = implode(', ', static::$fillable);

        $placeholders = implode(', ', array_fill(0, count(static::$fillable), '?'));

        $this->bindings = [];

        foreach (static::$fillable as $column) {
            $this->bindings[] = $this->values[$column] ?? null;
        }

        $this->query = "INSERT INTO " . static::$table .
            " ({$columns}) VALUES ({$placeholders})";

        try {
            $this->database->query($this->query, $this->bindings);

            return (int) $this->database->lastInsertId();
        } finally {
            $this->reset();
        }
    }

    public function update(): int
    {
        $fillable = array_values(array_filter(
            static::$fillable,
            fn($column) => $column !== 'id'
        ));

        $placeholders = implode(', ', array_map(
            fn($column) => "{$column} = ?",
            $fillable
        ));

        $this->bindings = [];

        foreach ($fillable as $column) {
            $this->bindings[] = $this->values[$column] ?? null;
        }

        $this->bindings[] = $this->values['id'];

        $this->query = "UPDATE " . static::$table .
            " SET {$placeholders} WHERE id = ?";

        try {
            return $this->database
                ->query($this->query, $this->bindings)
                ->rowCount();
        } finally {
            $this->reset();
        }
    }

    public function delete(): int
    {
        $this->bindings = [$this->values['id'] ?? null];
        $this->query = "DELETE FROM " . static::$table . " WHERE id = ?";

        try {
            return $this->database
                ->query($this->query, $this->bindings)
                ->rowCount();
        } finally {
            $this->reset();
        }
    }

    public function deleteWhere(array $filters = []): int
    {
        if (empty($filters)) {
            return 0;
        }

        $conditions = [];
        $this->bindings = [];

        foreach ($filters as $column => $value) {
            $conditions[] = "{$column} = ?";
            $this->bindings[] = $value;
        }

        $this->query = "DELETE FROM " . static::$table . " WHERE " . implode(' AND ', $conditions);

        try {
            return $this->database
                ->query($this->query, $this->bindings)
                ->rowCount();
        } finally {
            $this->reset();
        }
    }

    public function where(array $filters = []): static
    {
        if (empty($filters)) {
            return $this;
        }

        $conditions = [];

        foreach ($filters as $column => $value) {
            $conditions[] = "{$column} = ?";
            $this->bindings[] = $value;
        }

        $connector = stripos($this->query, ' WHERE ') === false ? ' WHERE ' : ' AND ';

        $this->query .= $connector . implode(' AND ', $conditions);

        return $this;
    }

    public function between(string $column, array $filters = []): static
    {
        if (count($filters) !== 2) {
            return $this;
        }

        $connector = stripos($this->query, ' WHERE ') === false ? ' WHERE ' : ' AND ';

        $this->query .= "{$connector}{$column} BETWEEN ? AND ?";

        $this->bindings[] = $filters[0];
        $this->bindings[] = $filters[1];

        return $this;
    }

    public function get(): array
    {
        try {
            $objects = $this->database
                ->query($this->query, $this->bindings)
                ->fetchAll(PDO::FETCH_ASSOC);

            $values = [];

            foreach ($objects as $object) {
                $values[] = new static($object);
            }

            return $values;
        } finally {
            $this->reset();
        }
    }

    public function first(): ?static
    {
        try {
            $object = $this->database
                ->query($this->query, $this->bindings)
                ->fetch(PDO::FETCH_ASSOC);

            return $object ? new static($object) : null;

        } finally {
            $this->reset();
        }
    }

    protected function reset(): void
    {
        $this->query = '';
        $this->bindings = [];
    }
}
