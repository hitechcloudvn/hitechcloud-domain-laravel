<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Domains & DNS endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/whois/{domain}', 'domains->domain()', ''],
        ['GET', '/domain', 'domains->domain2()', ''],
        ['GET', '/domain/{id}', 'domains->domainDetails()', ''],
        ['GET', '/domain/name/{name}', 'domains->domainNameDetails()', ''],
        ['GET', '/domain/{id}/ns', 'domains->domainNsGet()', ''],
        ['PUT', '/domain/{id}/ns', 'domains->domainNs()', ''],
        ['GET', '/domain/{id}/epp', 'domains->domainEppcode()', ''],
        ['POST', '/domain/{id}/sync', 'domains->domainSync()', ''],
        ['GET', '/domain/{id}/reglock', 'domains->domainReglock()', ''],
        ['PUT', '/domain/{id}/reglock', 'domains->domainReglockUpdate()', ''],
        ['PUT', '/domain/{id}/idprotection', 'domains->domainIdprotectionUpdate()', ''],
        ['GET', '/domain/{id}/contact', 'domains->domainContactGet()', ''],
        ['PUT', '/domain/{id}/contact', 'domains->domainContactUpdate()', ''],
        ['GET', '/domain/{id}/emforwarding', 'domains->domainEmailForwarding()', ''],
        ['PUT', '/domain/{id}/emforwarding', 'domains->domainEmailForwardingUpdate()', ''],
        ['PUT', '/domain/{id}/forwarding', 'domains->domainForwardingUpdate()', ''],
        ['GET', '/domain/{id}/autorenew', 'domains->domainAutorenew()', ''],
        ['PUT', '/domain/{id}/autorenew', 'domains->domainAutorenewUpdate()', 'dangerous'],
        ['POST', '/domain/lookup', 'domains->domainLookup()', ''],
        ['GET', '/domain/order', 'domains->domainTlds()', ''],
        ['POST', '/domain/order', 'domains->domainOrder()', 'dangerous'],
        ['GET', '/domain/order/{id}/form', 'domains->domainTldFroms()', ''],
        ['POST', '/domain/{id}/renew', 'domains->domainRenew()', 'dangerous'],
        ['GET', '/domain/{id}/dnssec/fetch', 'domains->domainDnssecFetch()', ''],
        ['GET', '/whoislookup/{domain}', 'domains->getWhois()', ''],
        ['GET', '/domain/{id}/documents', 'domains->getDocuments()', ''],
        ['POST', '/domain/{id}/reg', 'dnsManage->domainNsReg()', ''],
        ['GET', '/domain/{id}/dns', 'dnsManage->domainDns()', ''],
        ['POST', '/domain/{id}/dns', 'dnsManage->domainDnsAdd()', ''],
        ['PUT', '/domain/{id}/dns/{index}', 'dnsManage->domainDnsUpd()', ''],
        ['DELETE', '/domain/{id}/dns/{index}', 'dnsManage->domainDnsDel()', ''],
        ['GET', '/domain/{id}/dns/types', 'dnsManage->domainDnsSuported()', ''],
        ['GET', '/domain/{id}/dnssec/flags', 'dnsManage->domainDnssecGetFlags()', ''],
        ['GET', '/domain/{id}/dnssec', 'dnsManage->domainDnssecGet()', ''],
        ['PUT', '/domain/{id}/dnssec', 'dnsManage->domainDnssecAdd()', ''],
        ['DELETE', '/domain/{id}/dnssec/{key}', 'dnsManage->domainDnssecRemove()', ''],
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/dns', 'dns->dnsGet()', ''],
        ['POST', '/service/{service_id}/dns', 'dns->dnsAddZone()', ''],
        ['GET', '/service/{service_id}/dns', 'dns->dnsListZones()', ''],
        ['GET', '/service/{service_id}/dns/{zone_id}', 'dns->dnsGetZone()', ''],
        ['DELETE', '/service/{service_id}/dns/{zone_id}', 'dns->dnsDeleteZone()', 'dangerous'],
        ['POST', '/service/{service_id}/dns/{zone_id}/records', 'dns->dnsAddRecord()', ''],
        ['PUT', '/service/{service_id}/dns/{zone_id}/records/{record_id}', 'dns->dnsEditRecord()', ''],
        ['DELETE', '/service/{service_id}/dns/{zone_id}/records/{record_id}', 'dns->dnsDeleteRecord()', 'dangerous'],
        ['PUT', '/service/{service_id}/dns/{zone_id}/comment', 'dns->dnsZoneComment()', ''],
        ['GET', '/service/{id}/cloudns/zones', 'clouDns->zones()', ''],
        ['GET', '/service/{id}/cloudns/zone/{domain}/records', 'clouDns->records()', ''],
        ['POST', '/service/{id}/cloudns/zone/{domain}/record', 'clouDns->addRecord()', ''],
        ['PUT', '/service/{id}/cloudns/zone/{domain}/record/{record}', 'clouDns->editRecord()', ''],
        ['DELETE', '/service/{id}/cloudns/zone/{domain}/record/{record}', 'clouDns->deleteRecord()', 'dangerous'],
        ['GET', '/willexpired', 'willExpired->listExpiring()', ''],
        ['GET', '/willexpired/summary', 'willExpired->summary()', ''],
        ['GET', '/willexpired/config', 'willExpired->config()', ''],
        ['GET', '/willexpired/invoices', 'willExpired->invoices()', ''],
        ['GET', '/willexpired/requests', 'willExpired->requests()', ''],
        ['GET', '/willexpired/export', 'willExpired->exportAll()', ''],
        ['GET', '/willexpired/{type}/{id}', 'willExpired->itemDetail()', ''],
        ['POST', '/willexpired/{type}/{id}/renew', 'willExpired->renew()', 'dangerous'],
        ['GET', '/willexpired/{type}/{id}/autorenew', 'willExpired->getAutoRenew()', ''],
        ['PUT', '/willexpired/{type}/{id}/autorenew', 'willExpired->setAutoRenew()', 'dangerous'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:domain:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Domains & DNS API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudDomain::client()->...');

        return self::SUCCESS;
    }
}
