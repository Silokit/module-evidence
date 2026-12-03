<?php

declare(strict_types=1);

namespace SiloKit\Evidence\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SiloKit\Evidence\EvidenceExtension;

final class EvidenceExtensionTest extends TestCase
{
    public function testRegistryNameMatchesTheManifest(): void
    {
        $manifest = json_decode((string) file_get_contents(\dirname(__DIR__, 2) . '/silokit-module.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame($manifest['name'], EvidenceExtension::name(), 'Core refuses an extension whose name differs from its manifest');
    }
}
