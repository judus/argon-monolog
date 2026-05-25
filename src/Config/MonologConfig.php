<?php

declare(strict_types=1);

namespace Maduser\Argon\Monolog\Config;

use InvalidArgumentException;
use Monolog\Level;

final readonly class MonologConfig
{
    public const string DEFAULT_CHANNEL = 'argon';
    public const string DEFAULT_STREAM = 'php://stderr';

    public function __construct(
        public string $channel = self::DEFAULT_CHANNEL,
        public string $stream = self::DEFAULT_STREAM,
        public Level $level = Level::Debug,
        public bool $bubble = true,
    ) {
        if (trim($this->channel) === '') {
            throw new InvalidArgumentException('Monolog channel must not be empty.');
        }

        if (trim($this->stream) === '') {
            throw new InvalidArgumentException('Monolog stream must not be empty.');
        }
    }
}
