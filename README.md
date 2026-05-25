# argon-monolog

[![PHP](https://img.shields.io/badge/php-8.2+-blue)](https://www.php.net/)
[![Build](https://github.com/judus/argon-monolog/actions/workflows/php.yml/badge.svg?branch=main)](https://github.com/judus/argon-monolog/actions)
[![codecov](https://codecov.io/gh/judus/argon-monolog/branch/main/graph/badge.svg)](https://codecov.io/gh/judus/argon-monolog)
[![Psalm Level](https://shepherd.dev/github/judus/argon-monolog/coverage.svg)](https://shepherd.dev/github/judus/argon-monolog)
[![Latest Version](https://img.shields.io/packagist/v/maduser/argon-monolog.svg)](https://packagist.org/packages/maduser/argon-monolog)
[![Total Downloads](https://img.shields.io/packagist/dt/maduser/argon-monolog.svg?color=blue)](https://packagist.org/packages/maduser/argon-monolog)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Monolog integration for the Argon runtime stack.

## Installation

```bash
composer require maduser/argon-monolog
```

## Register

```php
use Maduser\Argon\Monolog\Provider\MonologServiceProvider;

$container->register(MonologServiceProvider::class);
```

The provider registers:

- `Monolog\Logger`
- `Psr\Log\LoggerInterface`
- `Maduser\Argon\Monolog\Config\MonologConfig`

`LoggerInterface` resolves to the same shared `Monolog\Logger` instance.

## Configuration

The default logger uses channel `argon`, writes to `php://stderr`, and accepts
all records at `debug` level and above.

You can configure it through container parameters before registering the
provider:

```php
use Maduser\Argon\Monolog\Config\MonologParameter;
use Maduser\Argon\Monolog\Provider\MonologServiceProvider;

$parameters = $container->getParameters();
$parameters->set(MonologParameter::CHANNEL, 'app');
$parameters->set(MonologParameter::STREAM, '/path/to/storage/logs/app.log');
$parameters->set(MonologParameter::LEVEL, 'info');
$parameters->set(MonologParameter::BUBBLE, true);

$container->register(MonologServiceProvider::class);
```

Supported log levels:

- `debug`
- `info`
- `notice`
- `warning`
- `error`
- `critical`
- `alert`
- `emergency`

Integer Monolog level values are also accepted.

## Override

For custom setup, register your own `MonologConfig`, `Monolog\Logger`, or
`Psr\Log\LoggerInterface` binding before registering the provider. Existing
bindings are not replaced.

## Quality Gates

```bash
composer check
composer test:coverage
composer psalm
composer phpcs
```
