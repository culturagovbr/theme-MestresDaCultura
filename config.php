<?php

return [
    'app.siteName' => 'Plataforma das Culturas Tradicionais e Populares do Brasil',
    'app.siteDescription' => 'Cadastro nacional de Mestras e Mestres e de Festejos Populares das culturas tradicionais e populares do Brasil.',

    // entidades habilitadas
    // Oportunidades segue habilitada porque as inscrições dependem dela; o que se remove é a navegação.
    'app.enabled.agents'        => false,
    'app.enabled.spaces'        => false,
    'app.enabled.projects'      => false,
    'app.enabled.events'        => true,
    'app.enabled.opportunities' => true,

    // Login por e-mail ou CPF e pelo gov.br, com o cliente do gov.br do subsite dos Mestres.
    'auth.config' => [
        'strategies' => [
            'govbr' => [
                'visible' => env('MDC_AUTH_GOV_BR_VISIBLE', false),
                'response_type' => env('AUTH_GOV_BR_RESPONSE_TYPE', 'code'),
                'scope' => env('AUTH_GOV_BR_SCOPE', null),
                'auth_endpoint' => env('AUTH_GOV_BR_ENDPOINT', null),
                'token_endpoint' => env('AUTH_GOV_BR_TOKEN_ENDPOINT', null),
                'nonce' => env('AUTH_GOV_BR_NONCE', null),
                'code_verifier' => env('AUTH_GOV_BR_CODE_VERIFIER', null),
                'code_challenge' => env('AUTH_GOV_BR_CHALLENGE', null),
                'code_challenge_method' => env('AUTH_GOV_BR_CHALLENGE_METHOD', null),
                'userinfo_endpoint' => env('AUTH_GOV_BR_USERINFO_ENDPOINT', null),
                'state_salt' => env('AUTH_GOV_BR_STATE_SALT', null),
                'applySealId' => env('AUTH_GOV_BR_APPLY_SEAL_ID', null),
                'menssagem_authenticated' => env('AUTH_GOV_BR_MENSSAGEM_AUTHENTICATED', 'Usuário já se autenticou pelo GovBr'),
                'dic_agent_fields_update' => json_decode(env('AUTH_GOV_BR_DICT_AGENT_FIELDS_UPDATE', '{}'), true),
                'url_logout' => env('AUTH_GOV_BR_URL_LOGOUT', 'https://sso.staging.acesso.gov.br/logout'),

                'client_id' => env('MDC_AUTH_GOV_BR_CLIENT_ID', null),
                'client_secret' => env('MDC_AUTH_GOV_BR_SECRET', null),
                'redirect_uri' => env('MDC_AUTH_GOV_BR_REDIRECT_URI', null),
            ],
        ],
    ],
];
