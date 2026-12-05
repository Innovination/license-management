<?php

return [
    'validate_url' => env('LICENSE_VALIDATE_URL', 'https://app.thechatiq.com/api/v1/license/validate'),
    'http_timeout' => (int) env('LICENSE_HTTP_TIMEOUT', 10),
    'activation_path' => env('LICENSE_ACTIVATION_PATH', 'license/activate'),
    'redirect_after_activation' => env('LICENSE_REDIRECT_AFTER_ACTIVATION', '/login'),
    'allow_local' => (bool) env('LICENSE_ALLOW_LOCAL', true),
    'local_hosts' => array_values(array_filter(array_map('trim', explode(',', env('LICENSE_LOCAL_HOSTS', 'localhost,127.0.0.1,127.0.1.1,::1'))))),
    'dev_subdomain_prefixes' => array_values(array_filter(array_map('trim', explode(',', env('LICENSE_DEV_PREFIXES', 'dev'))))),
    'table' => 'license_guard_activations',
];
