<?php

declare(strict_types=1);

namespace SiloKit\Evidence;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the evidence module: `$kit->extension('evidence')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class EvidenceExtension implements Extension
{
    public static function name(): string
    {
        return 'evidence';
    }
}
