<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use Closure;
use ReflectionClass;
use ReflectionNamedType;
use RuntimeException;

final class Container
{
    /** @var array<string, array{concrete: Closure|string|null, singleton: bool}> */
    private array $bindings = [];

    /** @var array<string, object> */
    private array $instances = [];

    public function bind(string $abstract, Closure|string|null $concrete = null, bool $singleton = false): void
    {
        $this->bindings[$abstract] = [
            'concrete' => $concrete ?? $abstract,
            'singleton' => $singleton,
        ];
    }

    public function singleton(string $abstract, Closure|string|null $concrete = null): void
    {
        $this->bind($abstract, $concrete, true);
    }

    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    public function get(string $abstract): object
    {
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        $binding = $this->bindings[$abstract] ?? [
            'concrete' => $abstract,
            'singleton' => false,
        ];

        $concrete = $binding['concrete'];
        $instance = $concrete instanceof Closure
            ? $concrete($this)
            : $this->build((string) $concrete);

        if (! is_object($instance)) {
            throw new RuntimeException(sprintf('Container binding for [%s] did not return an object.', $abstract));
        }

        if ($binding['singleton']) {
            $this->instances[$abstract] = $instance;
        }

        return $instance;
    }

    private function build(string $class): object
    {
        if (! class_exists($class)) {
            throw new RuntimeException(sprintf('Class [%s] cannot be resolved.', $class));
        }

        $reflection = new ReflectionClass($class);

        if (! $reflection->isInstantiable()) {
            throw new RuntimeException(sprintf('Class [%s] is not instantiable.', $class));
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $dependencies = [];

        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $dependencies[] = $this->get($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
                continue;
            }

            throw new RuntimeException(sprintf(
                'Unable to resolve parameter [$%s] for [%s].',
                $parameter->getName(),
                $class
            ));
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}
