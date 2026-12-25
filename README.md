# Salesinno License Guard

Reusable Laravel package for domain-bound license activation. The key is entered in a browser activation screen; the package validates it with the configured license API and stores an encrypted activation in the app database.

## Install from GitHub

Add the public repository to the consuming app's `composer.json`:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/Innovination/license-management.git" }
  ]
}
```

Then install the package:

```sh
composer require innovination/license-guard:^1.0
php artisan migrate
```

The package supports Laravel 11, 12, and 13.

Laravel package discovery registers the provider. It adds license enforcement to the `web` and `api` middleware groups and exposes the activation page at `/license/activate` by default. The activation route is exempt from the check so the user can submit a key.

Set these values in the consuming application's `.env`:

```dotenv
LICENSE_VALIDATE_URL=https://your-license-server.example/api/v1/license/validate
LICENSE_HTTP_TIMEOUT=10
LICENSE_ACTIVATION_PATH=license/activate
LICENSE_REDIRECT_AFTER_ACTIVATION=/login
LICENSE_ALLOW_LOCAL=true
LICENSE_LOCAL_HOSTS=localhost,127.0.0.1,::1
LICENSE_DEV_PREFIXES=dev
```

The validation endpoint must accept JSON `{ "license_key": "...", "domain": "..." }` and return a successful response with `{ "valid": true }`. It should reject disabled keys and keys that are not licensed for the requested domain.

## Notes

- The key is requested in the package's activation UI, not as a Composer install argument. Composer installs code; the app activates when first opened.
- `composer install` restores packages listed in `composer.lock`. Deleting the dependency from `composer.json` and updating the lock file removes it.
- This repository is public, so its source is available to anyone. License activation does not prevent a server owner from editing or removing installed PHP files. Stronger tamper resistance requires encoded distribution or keeping enforcement-critical logic on the license server.
- Local and testing environments are allowed by default for development. Set `LICENSE_ALLOW_LOCAL=false` to enforce activation there too.
