<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Domain\DomainClient;
use HiTechCloud\Domain\HttpSender;

/** Registers the HiTechCloud Domains & DNS client, facade alias, commands. */
final class DomainServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-domain';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-domain.php';
    }

    protected function clientClass(): string
    {
        return DomainClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/domain-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new DomainClient($options);
    }
}
