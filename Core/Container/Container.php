<?php

declare(strict_types=1);

namespace Core\Container;

use Exception;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionException;

class Container implements ContainerInterface
{
    private array $instances = [];
    
    private static Container $instance;

    public function get(string $id)
    {
        if (!$this->has($id)) {
            throw new Exception("Instance {$id} not found.");
        }

        $concrete = $this->instances[$id];

        if (is_object($concrete)) {
            return $concrete;
        }

        return $this->build($concrete);
    }
    
    public function has(string $id): bool
    {
        return array_key_exists($id, $this->instances);
    }

    public function set(mixed $abstract, mixed $concrete = null)
    {
        if(is_null($concrete)) {
            $concrete = $abstract;
        }

        $this->instances[$abstract] = $concrete;
    }

    public function build(mixed $concrete)
    {
        try {
            $reflection = new ReflectionClass($concrete);

            if (!$reflection->isInstantiable()) {
                throw new Exception($concrete . " not is instantiable");
            }

            $constructors = $reflection->getConstructor();

            if (is_null($constructors)) {
                return new $concrete;
            }

            $dependencies = $constructors->getParameters();

            $instances = [];

            foreach ($dependencies as $dependency) {
                $dependency = $dependency->getClass()->getName();

                if ($this->has($dependency)) {
                    $instances[] = $this->get($dependency);
                    continue;
                }

                $instances[] = $this->build($dependency);
            }

            return $reflection->newInstanceArgs($instances);
        } catch (ReflectionException $e) {
            throw new Exception($concrete . " not is class");
        }
    }

    public function instance()
    {
        if (!isset(self::$instance)){
            self::$instance = new self();
        }

        return self::$instance;
    }
}