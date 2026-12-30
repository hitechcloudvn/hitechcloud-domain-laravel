<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Domains & DNS for Laravel: Domain search, renewals and DNS records inside a Laravel application"></p>

# HiTechCloud Domains & DNS for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Domains & DNS. It registers the PHP client `hitechcloud/domain-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-domain-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-domain-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Availability and TLDs; Order and renew; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-domain-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-domain-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/domain-laravel)](https://packagist.org/packages/hitechcloud/domain-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/domain-sdk`](https://github.com/hitechcloudvn/hitechcloud-domain-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/domain-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/domain-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-domain-config
```

The service provider and the `HiTechCloudDomain` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-domain.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Domain\DomainClient;
use HiTechCloud\Laravel\Domain\Facades\Domain;

$result = Domain::client()->domains->domain2();

// or inject the client
public function show(DomainClient $client) { return $client->domains->domain2(); }
```

Errors are `HiTechCloud\Domain\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `domains` | 26 | Whois Domain; List Domains; Domain details; Domain details by name |
| `dnsManage` | 10 | Register domain nameservers; DNS records; Create DNS Records; Update DNS Records |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `dns` | 9 | List DNS; Add DNS Zone; List DNS for service; Get DNS details |
| `clouDns` | 5 | List DNS Zones; List Zone Records; Add DNS Record; Edit DNS Record |
| `willExpired` | 10 | List Expiring; Expiring Summary; Module Config; Open Renewal Invoices |

Each group is a property of the client, for example `Domain::client()->domains`. `php artisan hitechcloud:domain:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-domain-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:domain:ping        # check configuration and connectivity
php artisan hitechcloud:domain:endpoints   # list the 69 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Domain\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
