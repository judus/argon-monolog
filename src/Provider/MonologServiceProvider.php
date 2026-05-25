<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Provider;

use Maduser\Argon\Container\AbstractServiceProvider;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Container\Exceptions\ContainerException;
use Maduser\Argon\Monolog\Config\MonologConfig;
use Maduser\Argon\Monolog\Factory\MonologConfigFactory;
use Maduser\Argon\Monolog\Factory\MonologLoggerFactory;
use Maduser\Argon\Monolog\Factory\PsrLoggerFactory;
use Monolog\Logger;
use Psr\Log\LoggerInterface;

/**
 * @psalm-api
 */
final class MonologServiceProvider extends AbstractServiceProvider
{
    /**
     * @throws ContainerException
     */
    #[\Override]
    public function register(ArgonContainer $container): void
    {
        if (!$container->has(MonologConfig::class)) {
            $container->set(MonologConfig::class)
                ->factory(MonologConfigFactory::class, 'create')
                ->shared();
        }

        if (!$container->has(Logger::class)) {
            $container->set(Logger::class)
                ->factory(MonologLoggerFactory::class, 'create')
                ->shared();
        }

        if (!$container->has(LoggerInterface::class)) {
            $container->set(LoggerInterface::class, Logger::class)
                ->factory(PsrLoggerFactory::class, 'create')
                ->shared();
        }
    }
}
