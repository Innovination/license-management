<?php

namespace Salesinno\LicenseGuard\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Salesinno\LicenseGuard\Services\LicenseManager;

class ActivationController extends Controller
{
    public function create(Request $request): View
    {
        return view('license-guard::activate', ['domain' => $request->getHost()]);
    }

    public function store(Request $request, LicenseManager $licenses): RedirectResponse
    {
        $data = $request->validate(['license_key' => ['required', 'string', 'max:255']]);

        try {
            $licenses->activate(trim($data['license_key']), $request->getHost());
        } catch (\Throwable $exception) {
            report($exception);
            return back()->withInput()->withErrors([
                'license_key' => app()->hasDebugModeEnabled()
                    ? $exception->getMessage()
                    : 'Activation failed. Check the key and try again.',
            ]);
        }

        return redirect((string) config('license-guard.redirect_after_activation', '/login'))
            ->with('status', 'Your license is activated.');
    }
}
