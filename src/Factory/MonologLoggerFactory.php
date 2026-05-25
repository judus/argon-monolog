<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Factory;

use Maduser\Argon\Monolog\Config\MonologConfig;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

/**
 * @psalm-api
 */
final class MonologLoggerFactory
{
    public function create(MonologConfig $config): Logger
    {
        $logger = new Logger($config->channel);

        $logger->pushHandler(new StreamHandler(
            stream: $config->stream,
            level: $config->level,
            bubble: $config->bubble,
        ));

        return $logger;
    }
}
