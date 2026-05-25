<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Factory;

use InvalidArgumentException;
use Maduser\Argon\Container\ArgonContainer;
use Maduser\Argon\Monolog\Config\MonologConfig;
use Maduser\Argon\Monolog\Config\MonologParameter;
use Monolog\Level;

/**
 * @psalm-api
 */
final class MonologConfigFactory
{
    public function create(ArgonContainer $container): MonologConfig
    {
        $parameters = $container->getParameters();

        return new MonologConfig(
            channel: $this->stringParameter(
                $parameters->get(MonologParameter::CHANNEL, MonologConfig::DEFAULT_CHANNEL),
                MonologParameter::CHANNEL
            ),
            stream: $this->stringParameter(
                $parameters->get(MonologParameter::STREAM, MonologConfig::DEFAULT_STREAM),
                MonologParameter::STREAM
            ),
            level: $this->levelParameter($parameters->get(MonologParameter::LEVEL, Level::Debug->name)),
            bubble: $this->boolParameter($parameters->get(MonologParameter::BUBBLE, true), MonologParameter::BUBBLE),
        );
    }

    private function stringParameter(mixed $value, string $name): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf('Parameter "%s" must be a string.', $name));
        }

        return $value;
    }

    private function boolParameter(mixed $value, string $name): bool
    {
        if (!is_bool($value)) {
            throw new InvalidArgumentException(sprintf('Parameter "%s" must be a boolean.', $name));
        }

        return $value;
    }

    private function levelParameter(mixed $value): Level
    {
        if ($value instanceof Level) {
            return $value;
        }

        if (is_int($value)) {
            return Level::from($value);
        }

        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf(
                'Parameter "%s" must be a string or integer.',
                MonologParameter::LEVEL
            ));
        }

        if (is_numeric($value)) {
            return Level::from((int) $value);
        }

        return match (strtolower($value)) {
            'debug' => Level::Debug,
            'info' => Level::Info,
            'notice' => Level::Notice,
            'warning' => Level::Warning,
            'error' => Level::Error,
            'critical' => Level::Critical,
            'alert' => Level::Alert,
            'emergency' => Level::Emergency,
            default => throw new InvalidArgumentException(sprintf(
                'Parameter "%s" contains unsupported log level "%s".',
                MonologParameter::LEVEL,
                $value
            )),
        };
    }
}
