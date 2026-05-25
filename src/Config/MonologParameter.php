<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Config;

/**
 * @psalm-api
 */
final class MonologParameter
{
    public const string CHANNEL = 'monolog.channel';
    public const string STREAM = 'monolog.stream';
    public const string LEVEL = 'monolog.level';
    public const string BUBBLE = 'monolog.bubble';

    /**
     * @psalm-suppress UnusedConstructor
     */
    private function __construct()
    {
    }
}
