<?php

/**
 * Secrets : variable d'environnement en priorité (serveur de prod),
 * sinon fichier local site/config/env.php (ignoré par git).
 */
$env = is_file(__DIR__ . '/env.php') ? require __DIR__ . '/env.php' : [];
$apiToken = getenv('KIRBY_API_TOKEN') ?: ($env['KIRBY_API_TOKEN'] ?? null);

return [
    'debug' => false,

    // Formats d'image demandés par le site (KQL n'accepte que des noms de preset).
    'thumbs' => [
        'presets' => [
            'panel' => ['width' => 1400, 'quality' => 80],
            'stage' => ['width' => 2400, 'quality' => 80],
            // Aperçu dans les réseaux sociaux et messageries (og:image).
            'share' => ['width' => 1200, 'height' => 630, 'crop' => true, 'quality' => 80],
        ],
    ],

    'kql' => [
        'token' => $apiToken,
    ],
];
