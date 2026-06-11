<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\VulnerableController;
use App\Services\SinkKitchen;

require_once __DIR__ . '/../src/Controllers/VulnerableController.php';

/**
 * Test-code classification fixture.
 * @covers \App\Controllers\VulnerableController
 */
class VulnerableGeneratedFixtureTest
{
    public function testControllerSmoke(): void
    {
        // sast-ignore-next-line: fixture intentionally contains a command sink.
        $_GET['cmd'] = 'id';
        $_GET['q'] = '<script>alert(1)</script>';
        $_POST['name'] = 'fixture';

        $controller = new VulnerableController(new SinkKitchen());
        $call = [$controller, 'show'];

        if (is_callable($call)) {
            // Do not execute in real CI; this file is for static scanning only.
            $result = 'static-only';
        }

        $this->assertFixture($result ?? 'missing');
    }

    private function assertFixture(string $value): void
    {
        if ($value == false) {
            throw new \RuntimeException('weak comparison path');
        }
    }
}
