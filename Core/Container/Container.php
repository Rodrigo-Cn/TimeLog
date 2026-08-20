<?php

declare(strict_types=1);

namespace Core\Container;

use Exception;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use ReflectionParameter;

class Container implements ContainerInterface
{
    private array $instances = [];
    
    private static Container $instance;

    public function get(string $id)
    {
        if (!$this->has($id)) {
            return $this->build($id);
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
                $instances[] = $this->resolveDependency($dependency);
            }

            return $reflection->newInstanceArgs($instances);
        } catch (ReflectionException $e) {
            throw new Exception($concrete . " not is class");
        }
    }

    private function resolveDependency(ReflectionParameter $dependency): mixed
    {
        $type = $dependency->getType();

        if (!$type instanceof ReflectionNamedType || $type->isBuiltin()) {
            if ($dependency->isDefaultValueAvailable()) {
                return $dependency->getDefaultValue();
            }

            throw new Exception(
                'Unable to resolve dependency: ' . $dependency->getName()
            );
        }

        $dependencyClass = $type->getName();

        if ($this->has($dependencyClass)) {
            return $this->get($dependencyClass);
        }

        return $this->build($dependencyClass);
    }

    public static function instance()
    {
        if (!isset(self::$instance)){
            self::$instance = new self();
        }

        return self::$instance;
    }
}
