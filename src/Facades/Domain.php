<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Domain\DomainClient.
 *
 * @property-read \HiTechCloud\Domain\Resources\DomainsResource $domains
 * @property-read \HiTechCloud\Domain\Resources\DnsManageResource $dnsManage
 * @property-read \HiTechCloud\Domain\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Domain\Resources\DnsResource $dns
 * @property-read \HiTechCloud\Domain\Resources\ClouDnsResource $clouDns
 * @property-read \HiTechCloud\Domain\Resources\WillExpiredResource $willExpired
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Domain\DomainClient
 */
final class Domain extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-domain';
    }

    /** The underlying client, for resource access: Domain::client()->domains->... */
    public static function client(): \HiTechCloud\Domain\DomainClient
    {
        /** @var \HiTechCloud\Domain\DomainClient */
        return static::getFacadeRoot();
    }
}
