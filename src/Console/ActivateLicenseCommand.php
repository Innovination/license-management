<?php

namespace Salesinno\LicenseGuard\Console;

use Illuminate\Console\Command;
use Salesinno\LicenseGuard\Services\LicenseManager;

class ActivateLicenseCommand extends Command
{
    protected $signature = 'license-guard:activate {key?} {--domain=}';
    protected $description = 'Activate this installation using its license key';

    public function handle(LicenseManager $licenses): int
    {
        $key = $this->argument('key') ?: $this->secret('License key');
        $domain = $this->option('domain') ?: parse_url((string) config('app.url'), PHP_URL_HOST);
        if (! $key || ! $domain) {
            $this->error('A license key and application domain are required.');
            return self::FAILURE;
        }

        try {
            $licenses->activate($key, $domain);
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        $this->info("License activated for {$domain}.");
        return self::SUCCESS;
    }
}
