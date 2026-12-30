<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Domains & DNS for Laravel"></p>

# HiTechCloud Domains & DNS for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Domain search, renewals and DNS records inside a Laravel application.

Download: [PowerPoint](hitechcloud-domain-laravel-en.pptx) · [PDF](hitechcloud-domain-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Expiry reminders are kept outside the application | A scheduled job reads expiring names and notifies your users |
| Nobody knows if the settings on the new server are right | hitechcloud:domain:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Availability and TLDs; Order and renew; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/domain-laravel | This package: provider, facade, config file and commands |
| hitechcloud/domain-sdk | PHP client with 69 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-domain.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/domain-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-domain-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:domain:ping
php artisan hitechcloud:domain:endpoints
```

## Before you deploy

- **Orders cost money.** Registration and renewal create real invoices outside the OTE sandbox
- **Not the reseller API.** Resellers with an API contract should use the HiTechCloud Registrar SDK instead
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-domain-laravel-en.pdf)
