<?php

declare(strict_types=1);

namespace App\Runtime;

use App\Types\BaseModel;
use App\Types\Renderable;
use App\Types\UserRecord;

class MagicBox
{
    private array $bag = [];

    public function __get(string $name): mixed
    {
        return $this->bag[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        $this->bag[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->bag[$name]);
    }

    public function __unset(string $name): void
    {
        unset($this->bag[$name]);
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $arguments[0] ?? $name;
    }

    public static function __callStatic(string $name, array $arguments): mixed
    {
        return $arguments[0] ?? $name;
    }

    public function __wakeup(): void
    {
        $this->bag['wakeup'] = true;
    }

    public function __destruct()
    {
        $this->bag['destructed'] = true;
    }

    public function __toString(): string
    {
        return json_encode($this->bag) ?: '{}';
    }
}

class DynamicRuntime
{
    public function run(string $className = UserRecord::class, string $methodName = 'render', mixed $payload = null): mixed
    {
        $box = new MagicBox();
        $box->{$methodName} = $payload;
        $readBack = $box->{$methodName};
        $box->$methodName($payload);
        MagicBox::$methodName($payload);

        $object = new $className((string)$payload, 1);
        $reflection = new \ReflectionClass($className);
        $method = $reflection->hasMethod($methodName) ? $reflection->getMethod($methodName) : null;
        $callable = [$object, $methodName];

        if (is_callable($callable)) {
            return call_user_func($callable, $readBack);
        }

        return $method?->getName() ?? $readBack;
    }

    public function anonymous(string $name): BaseModel&Renderable
    {
        return new class($name) extends BaseModel implements Renderable {
            public function render(): string
            {
                return '<b>' . $this->name . '</b>';
            }
        };
    }
}
