<?php

namespace core;

use ReflectionClass;

class Container implements ContainerInterface
{
    private array $bindings = [];
    public function __construct(
        public readonly ResolveContainer $resolveContainer
    )
    {
    }

    public function bind(
        string $key,
        mixed $value
    )
    {
        $this->bindings[$key] = $value;
    }

    public function get(string $key)
    {
        if (isset($this->bindings[$key])) {
            $binding = $this->bindings[$key];
            if ($binding instanceof \Closure) {
                return $binding();
            }
            return $binding;
        }

        if (class_exists($key)) {
            return $this->resolveContainer->instance($key, $this);
        }
    }

    public function addDefinitions(array|string $definitions)
    {
        if(
            is_string($definitions) &&
            ($file = APP_PATH . DIRECTORY_SEPARATOR . $definitions) &&
            file_exists($file)
        ) {
            $definitions = require $file;
        }

        foreach ($definitions as $key => $dependency) {
            $this->bind($key, $dependency);
        }
    }

}