<?php

function get_db(): PDO
{
    $config = require __DIR__ . '/config.php';
    $db = $config['db'];

    $pdo = new PDO(
        $db['dsn'],
        $db['user'],
        $db['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    if (str_starts_with($db['dsn'], 'sqlite:')) {
        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    return $pdo;
}
