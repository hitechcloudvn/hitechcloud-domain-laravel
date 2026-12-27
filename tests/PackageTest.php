<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain\Tests;

use HiTechCloud\Laravel\Domain\Console\EndpointsCommand;
use HiTechCloud\Laravel\Domain\Facades\Domain;
use HiTechCloud\Domain\DomainClient;
use HiTechCloud\Domain\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(DomainClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-domain'));
        self::assertSame($client, Domain::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Domain::client()->domains->domain2();
        self::assertSame('/v1/domain', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Domain::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(69, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:domain:endpoints')
            ->expectsOutputToContain('/whois/{domain}')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:domain:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:domain:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/domain-laravel')->assertExitCode(0);
    }
}
