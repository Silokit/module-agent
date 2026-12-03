<?php

declare(strict_types=1);

namespace SiloKit\Agent;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the agent module: `$kit->extension('agent')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class AgentExtension implements Extension
{
    public static function name(): string
    {
        return 'agent';
    }
}
