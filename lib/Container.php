<?php

class Container
{
    public array $dependencyTable = [];

    public function register(string $className)
    {
        $reflection = new ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        if (!array_key_exists($className, $this->dependencyTable)) {
            $this->dependencyTable[$className] = [];
        } else {
            return;
        }

        if ($constructor == null)
            return;

        $parameters = $constructor->getParameters();

        foreach ($parameters as $parameter) {
            $parameterType = $parameter->getType();

            if ($parameterType == null) {
                echo "Error: please use type hints for constructor parameter `" . $parameter->getName() . "` in class `" . $className . '`';
                die;
            }

            $parameterTypeName = $parameterType->getName();

            $this->dependencyTable[$className][] = $parameterTypeName;
            $this->register($parameterTypeName);
        }
    }

    public function create(string $className)
    {
        if (!array_key_exists($className, $this->dependencyTable)) {
            echo 'Error: please register `' . $className . '` first!';
            die;
        }

        $arguments = [];

        foreach ($this->dependencyTable[$className] as $dependency) {
            $arguments[] = $this->create($dependency);
        }

        return new $className(...$arguments);
    }
}