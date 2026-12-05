# Salesinno License Guard

Reusable Laravel package for domain-bound license activation. The key is entered in a browser activation screen; the package validates it with the configured license API and stores an encrypted activation in the app database.

## Install from a private GitHub repository

Add the repository to the consuming app's `composer.json` (replace the URL with the private package repo):

```json
{
  "repositories": [
    { "type": "vcs", "url": "git@github.com:Innovination/license-management.git" }
  ]
}
```

Then install the package:

```sh
composer require salesinno/license-guard:dev-main
php artisan migrate
```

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
- A private Composer repository controls who can download source. It does not hide source already installed in `vendor`; a server owner can still edit or remove PHP files. Stronger tamper resistance requires encoded distribution or keeping enforcement-critical logic on the license server.
- Local and testing environments are allowed by default for development. Set `LICENSE_ALLOW_LOCAL=false` to enforce activation there too.
