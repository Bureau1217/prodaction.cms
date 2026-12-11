<?php

/**
 * Endpoint KQL protégé par un token Bearer.
 *
 * POST /api/kql
 * Header : Authorization: Bearer <kql.token>
 * Body   : requête KQL en JSON ({ "query": "...", "select": {...} })
 *
 * Nécessite le plugin officiel getkirby/kql.
 */

use Kirby\Cms\App;
use Kirby\Http\Response;
use Kirby\Kql\Kql;

App::plugin('prodaction/kql-bearer', [
    'api' => [
        'routes' => [
            [
                'pattern' => 'kql', // → /api/kql (préfixe par défaut de nuxt-kql)
                'method'  => 'POST',
                'auth'    => false, // auth Kirby désactivée : on vérifie le token nous-mêmes
                'action'  => function () {
                    $kirby  = App::instance();
                    $token  = trim((string) $kirby->option('kql.token'));
                    $header = (string) $kirby->request()->header('Authorization');

                    // Token absent ou vide = refus (jamais d'API ouverte par erreur de config)
                    if ($token === '' || !hash_equals('Bearer ' . $token, $header)) {
                        return Response::json(['code' => 401, 'status' => 'Unauthorized'], 401);
                    }

                    return [
                        'code'   => 200,
                        'status' => 'ok',
                        'result' => Kql::run($kirby->request()->get()),
                    ];
                },
            ],
        ],
    ],
]);
