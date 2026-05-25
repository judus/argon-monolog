<?php

declare(strict_types=1);

namespace Tests\Unit\Config;

use InvalidArgumentException;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Monolog\Config\MonologConfig;
use Maduser\Argon\Monolog\Config\MonologParameter;
use Maduser\Argon\Monolog\Factory\MonologConfigFactory;
use Monolog\Level;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MonologConfigFactoryTest extends TestCase
{
    /**
     * @return iterable<string, array{int|string, Level}>
     */
    public static function logLevelProvider(): iterable
    {
        yield 'debug' => ['debug', Level::Debug];
        yield 'info' => ['info', Level::Info];
        yield 'notice' => ['notice', Level::Notice];
        yield 'warning' => ['warning', Level::Warning];
        yield 'error' => ['error', Level::Error];
        yield 'critical' => ['critical', Level::Critical];
        yield 'alert' => ['alert', Level::Alert];
        yield 'emergency' => ['emergency', Level::Emergency];
        yield 'integer' => [Level::Warning->value, Level::Warning];
        yield 'numeric-string' => [(string) Level::Error->value, Level::Error];
    }

    public function testCreatesDefaultConfig(): void
    {
        $config = (new MonologConfigFactory())->create(new ArgonContainer());

        self::assertSame(MonologConfig::DEFAULT_CHANNEL, $config->channel);
        self::assertSame(MonologConfig::DEFAULT_STREAM, $config->stream);
        self::assertSame(Level::Debug, $config->level);
        self::assertTrue($config->bubble);
    }

    public function testCreatesConfigFromParameters(): void
    {
        $container = new ArgonContainer();
        $parameters = $container->getParameters();
        $parameters->set(MonologParameter::CHANNEL, 'app');
        $parameters->set(MonologParameter::STREAM, '/tmp/app.log');
        $parameters->set(MonologParameter::LEVEL, 'warning');
        $parameters->set(MonologParameter::BUBBLE, false);

        $config = (new MonologConfigFactory())->create($container);

        self::assertSame('app', $config->channel);
        self::assertSame('/tmp/app.log', $config->stream);
        self::assertSame(Level::Warning, $config->level);
        self::assertFalse($config->bubble);
    }

    #[DataProvider('logLevelProvider')]
    public function testCreatesConfigWithSupportedLogLevels(int|string $level, Level $expected): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::LEVEL, $level);

        $config = (new MonologConfigFactory())->create($container);

        self::assertSame($expected, $config->level);
    }

    public function testRejectsInvalidLevel(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::LEVEL, 'loud');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('unsupported log level "loud"');

        (new MonologConfigFactory())->create($container);
    }

    public function testRejectsNonStringChannel(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::CHANNEL, true);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "monolog.channel" must be a string.');

        (new MonologConfigFactory())->create($container);
    }

    public function testRejectsNonStringStream(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::STREAM, true);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "monolog.stream" must be a string.');

        (new MonologConfigFactory())->create($container);
    }

    public function testRejectsNonBooleanBubble(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::BUBBLE, 'yes');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "monolog.bubble" must be a boolean.');

        (new MonologConfigFactory())->create($container);
    }

    public function testRejectsNonScalarLevel(): void
    {
        $container = new ArgonContainer();
        $container->getParameters()->set(MonologParameter::LEVEL, true);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Parameter "monolog.level" must be a string or integer.');

        (new MonologConfigFactory())->create($container);
    }
}
