<?php

declare(strict_types=1);

namespace App\Attributes;

/**
 * Generic route attribute used to trigger route, route_param, php_attribute, and annotation facts.
 * @Annotation
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class Route
{
    /** @param array<int,string> $methods */
    public function __construct(
        public string $path,
        public array $methods = ['GET'],
        public ?string $name = null,
        public array $middleware = []
    ) {
    }
}

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class Get extends Route
{
    public function __construct(string $path, ?string $name = null)
    {
        parent::__construct($path, ['GET'], $name);
    }
}

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::IS_REPEATABLE)]
class Post extends Route
{
    public function __construct(string $path, ?string $name = null)
    {
        parent::__construct($path, ['POST'], $name);
    }
}
