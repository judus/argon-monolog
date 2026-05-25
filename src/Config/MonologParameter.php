<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Config;

/**
 * @psalm-api
 */
final class MonologParameter
{
    public const CHANNEL = 'monolog.channel';
    public const STREAM = 'monolog.stream';
    public const LEVEL = 'monolog.level';
    public const BUBBLE = 'monolog.bubble';

    /**
     * @psalm-suppress UnusedConstructor
     */
    private function __construct()
    {
    }
}
