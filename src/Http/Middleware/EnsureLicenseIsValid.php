<?php

namespace Salesinno\LicenseGuard\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Salesinno\LicenseGuard\Services\LicenseManager;
use Symfony\Component\HttpFoundation\Response;

class EnsureLicenseIsValid
{
    public function __construct(private readonly LicenseManager $licenses)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isExempt($request)) {
            return $next($request);
        }

        if (! $this->licenses->isValidFor($request->getHost())) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'A valid application license is required.'], 403);
            }

            return redirect()->route('license-guard.activate');
        }

        return $next($request);
    }

    private function isExempt(Request $request): bool
    {
        if (app()->environment(['local', 'testing']) && (bool) config('license-guard.allow_local', true)) {
            return true;
        }

        return $request->routeIs('license-guard.activate', 'license-guard.activate.store');
    }
}
