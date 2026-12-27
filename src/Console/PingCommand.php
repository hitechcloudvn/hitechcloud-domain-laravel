<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Domain\Console;

use Illuminate\Console\Command;
use HiTechCloud\Domain\DomainClient;
use HiTechCloud\Domain\Exception\ApiError;

/** Checks connectivity and credentials by calling domain2 (GET /domain). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:domain:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Domains & DNS';

    public function handle(DomainClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->domains->domain2();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /domain');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
