<?php

namespace Salesinno\LicenseGuard\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LicenseManager
{
    public function activate(string $key, string $domain): void
    {
        $url = (string) config('license-guard.validate_url');
        if ($url === '') {
            throw new \RuntimeException('License validation URL is not configured.');
        }

        $response = Http::acceptJson()
            ->asJson()
            ->timeout((int) config('license-guard.http_timeout', 10))
            ->post($url, ['license_key' => $key, 'domain' => $domain]);

        if (! $response->successful() || ! $response->json('valid')) {
            throw new \RuntimeException($response->json('message') ?: 'This license key could not be activated for this domain.');
        }

        $bundle = [
            'license_key' => $key,
            'domain' => strtolower($domain),
            'signature' => $this->signature($key, strtolower($domain)),
            'activated_at' => now()->toIso8601String(),
        ];

        DB::table(config('license-guard.table'))
            ->where('id', 1)
            ->updateOrInsert(['id' => 1], [
                'payload' => Crypt::encryptString(json_encode($bundle, JSON_THROW_ON_ERROR)),
                'updated_at' => now(),
                'created_at' => now(),
            ]);
    }

    public function isValidFor(string $domain): bool
    {
        $encrypted = DB::table(config('license-guard.table'))->where('id', 1)->value('payload');
        if (! $encrypted) {
            return false;
        }

        try {
            $bundle = json_decode(Crypt::decryptString($encrypted), true, flags: JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return false;
        }

        $licensedDomain = strtolower((string) ($bundle['domain'] ?? ''));
        if (! isset($bundle['license_key'], $bundle['signature']) || ! $this->domainMatches(strtolower($domain), $licensedDomain)) {
            return false;
        }

        return hash_equals($this->signature((string) $bundle['license_key'], $licensedDomain), (string) $bundle['signature']);
    }

    private function signature(string $key, string $domain): string
    {
        return hash_hmac('sha256', $key . '|' . $domain, (string) config('app.key'));
    }

    private function domainMatches(string $requestDomain, string $licensedDomain): bool
    {
        if ($requestDomain === $licensedDomain) {
            return true;
        }

        foreach (config('license-guard.local_hosts', []) as $host) {
            if (hash_equals(strtolower((string) $host), $requestDomain)) {
                return (bool) config('license-guard.allow_local', true);
            }
        }

        foreach (config('license-guard.dev_subdomain_prefixes', []) as $prefix) {
            $prefix = strtolower((string) $prefix);
            if ($prefix !== '' && str_starts_with($requestDomain, $prefix . '.') && str_ends_with($requestDomain, '.' . $licensedDomain)) {
                return true;
            }
        }

        return false;
    }
}
