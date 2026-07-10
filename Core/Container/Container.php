<?php

declare(strict_types=1);

namespace Core\Container;

use Exception;
use Psr\Container\ContainerInterface;

class Container implements ContainerInterface
{
    private array $instances = [];
    
    private static Container $instance;

    public function get(string $id)
    {   
        if ($this->has($id)) {
            return $this->instances[$id];
        }

        throw new Exception("Instance $id not found!");
    }
    
    public function has(string $id): bool
    {
        return array_key_exists($id, $this->instances);
    }

    public function set(string $id, mixed $instance)
    {
        $this->instances[$id] = $instance;
    }

    public function instance()
    {
        if (!isset(self::$instance)){
            self::$instance = new self();
        }

        return self::$instance;
    }
}