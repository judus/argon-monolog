<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Factory;

use Monolog\Logger;
use Psr\Log\LoggerInterface;

/**
 * @psalm-api
 */
final class PsrLoggerFactory
{
    public function create(Logger $logger): LoggerInterface
    {
        return $logger;
    }
}
