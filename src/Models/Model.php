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

        $this->query .= ' WHERE ' . implode(' AND ', $conditions);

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