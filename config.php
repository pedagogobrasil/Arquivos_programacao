<?php

$defaultDsn = 'sqlite:' . __DIR__ . '/aecapi.sqlite';

return [
    'db' => [
        'dsn' => getenv('AECAPI_DSN') ?: $defaultDsn,
        'user' => getenv('AECAPI_DB_USER') ?: null,
        'password' => getenv('AECAPI_DB_PASS') ?: null,
    ],
];
