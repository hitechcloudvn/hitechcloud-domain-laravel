<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Domain\Facades\Domain;
use HiTechCloud\Laravel\Domain\DomainServiceProvider;
use HiTechCloud\Domain\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Domain\DomainClient::class);
        Domain::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, DomainServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudDomain' => Domain::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-domain.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-domain.key', 'test_key');
    }
}
