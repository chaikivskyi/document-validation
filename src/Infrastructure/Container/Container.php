<?php

namespace App\Infrastructure\Container;

use Closure;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;
use RuntimeException;

final class Container
{
    /**
     * @var array<string, Closure(self): mixed>
     */
    private array $factories = [];

    /**
     * @var array<string, mixed>
     */
    private array $instances = [];

    /**
     * @param Closure(self): mixed $factory
     */
    public function set(string $class, Closure $factory): void
    {
        $this->factories[$class] = $factory;
        unset($this->instances[$class]);
    }

    /**
     * @template T
     * @param class-string<T> $class
     * @return T
     */
    public function get(string $class): mixed
    {
        if (array_key_exists($class, $this->instances)) {
            return $this->instances[$class];
        }

        if (isset($this->factories[$class])) {
            return $this->instances[$class] = ($this->factories[$class])($this);
        }

        return $this->instances[$class] = $this->autowire($class);
    }

    public function has(string $class): bool
    {
        return isset($this->factories[$class]);
    }

    private function autowire(string $class): object
    {
        if (!class_exists($class)) {
            throw new RuntimeException(sprintf(
                'Cannot resolve "%s": no binding is registered and it is not an instantiable class.',
                $class,
            ));
        }

        $reflectionClass = new ReflectionClass($class);

        if (!$reflectionClass->isInstantiable()) {
            throw new RuntimeException(sprintf(
                'Cannot autowire "%s": it is not instantiable (interface or abstract). Register a binding with set().',
                $class,
            ));
        }

        $constructor = $reflectionClass->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $arguments = array_map(
            fn (ReflectionParameter $parameter): mixed => $this->resolveParameter($class, $parameter),
            $constructor->getParameters(),
        );

        return $reflectionClass->newInstanceArgs($arguments);
    }

    private function resolveParameter(string $class, ReflectionParameter $parameter): mixed
    {
        $type = $parameter->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            return $this->get($type->getName());
        }

        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        if ($type !== null && $type->allowsNull()) {
            return null;
        }

        throw new RuntimeException(sprintf(
            'Cannot autowire parameter "$%s" of "%s": it has no resolvable class type, default value, or binding.',
            $parameter->getName(),
            $class,
        ));
    }
}
