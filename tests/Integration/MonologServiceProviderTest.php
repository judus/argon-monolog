<?php

declare(strict_types=1);

namespace Tests\Integration;

use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Container\Exceptions\ContainerException;
use Maduser\Argon\Container\Exceptions\NotFoundException;
use Maduser\Argon\Monolog\Config\MonologConfig;
use Maduser\Argon\Monolog\Config\MonologParameter;
use Maduser\Argon\Monolog\Provider\MonologServiceProvider;
use Monolog\Level;
use Monolog\Logger;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class MonologServiceProviderTest extends TestCase
{
    /**
     * @throws ContainerException
     * @throws NotFoundException
     */
    public function testRegistersSharedPsrLoggerBackedByMonolog(): void
    {
        $container = new ArgonContainer();
        $container->register(MonologServiceProvider::class);

        $monolog = $container->get(Logger::class);
        $psrLogger = $container->get(LoggerInterface::class);

        self::assertInstanceOf(Logger::class, $psrLogger);
        self::assertSame($monolog, $psrLogger);
        self::assertSame($psrLogger, $container->get(LoggerInterface::class));
    }

    /**
     * @throws ContainerException
     * @throws NotFoundException
     */
    public function testUsesContainerParametersForLoggerConfiguration(): void
    {
        $logFile = $this->temporaryLogFile();

        $container = new ArgonContainer();
        $parameters = $container->getParameters();
        $parameters->set(MonologParameter::CHANNEL, 'test-channel');
        $parameters->set(MonologParameter::STREAM, $logFile);
        $parameters->set(MonologParameter::LEVEL, 'info');
        $container->register(MonologServiceProvider::class);

        $logger = $container->get(Logger::class);
        $logger->debug('hidden-message');
        $logger->info('visible-message');

        $contents = (string) file_get_contents($logFile);

        self::assertSame('test-channel', $logger->getName());
        self::assertStringContainsString('visible-message', $contents);
        self::assertStringNotContainsString('hidden-message', $contents);
    }

    /**
     * @throws ContainerException
     * @throws NotFoundException
     */
    public function testDoesNotReplaceExistingBindings(): void
    {
        $container = new ArgonContainer();
        $customConfig = new MonologConfig(channel: 'custom', level: Level::Error);
        $customLogger = new Logger('custom');

        $container->set(MonologConfig::class, static fn(): MonologConfig => $customConfig);
        $container->set(Logger::class, static fn(): Logger => $customLogger);
        $container->set(LoggerInterface::class, static fn(): LoggerInterface => $customLogger);
        $container->register(MonologServiceProvider::class);

        self::assertSame($customConfig, $container->get(MonologConfig::class));
        self::assertSame($customLogger, $container->get(Logger::class));
        self::assertSame($customLogger, $container->get(LoggerInterface::class));
    }

    private function temporaryLogFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'argon-monolog-');

        self::assertIsString($path);

        return $path;
    }
}
