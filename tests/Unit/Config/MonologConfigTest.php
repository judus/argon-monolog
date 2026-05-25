<?php

declare(strict_types=1);

namespace Tests\Unit\Config;

use InvalidArgumentException;
use Maduser\Argon\Monolog\Config\MonologConfig;
use PHPUnit\Framework\TestCase;

final class MonologConfigTest extends TestCase
{
    public function testRejectsEmptyChannel(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('channel must not be empty');

        new MonologConfig(channel: ' ');
    }

    public function testRejectsEmptyStream(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('stream must not be empty');

        new MonologConfig(stream: ' ');
    }
}
