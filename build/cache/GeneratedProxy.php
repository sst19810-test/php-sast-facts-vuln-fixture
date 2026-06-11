<?php

declare(strict_types=1);

namespace Build\Cache;

/**
 * Generated build-artifact fixture.
 * @generated
 */
class GeneratedProxy
{
    public function proxy(mixed $payload): mixed
    {
        $callable = $_GET['proxy_callable'] ?? 'strlen';
        return $callable((string)$payload);
    }
}
