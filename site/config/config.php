<?php

/**
 * Secrets : variable d'environnement en priorité (serveur de prod),
 * sinon fichier local site/config/env.php (ignoré par git).
 */
$env = is_file(__DIR__ . '/env.php') ? require __DIR__ . '/env.php' : [];
$apiToken = getenv('KIRBY_API_TOKEN') ?: ($env['KIRBY_API_TOKEN'] ?? null);

return [
    'debug' => false,

    'kql' => [
        'token' => $apiToken,
    ],
];
