<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Support\Env;

Env::load(__DIR__ . '/.env');

$db = [
    'host' => Env::get('DB_HOST', '127.0.0.1'),
    'port' => Env::get('DB_PORT', '3306'),
    'database' => Env::get('DB_DATABASE', ''),
    'username' => Env::get('DB_USERNAME', ''),
    'password' => Env::get('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'dsn_template' => 'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
];

$dsn = sprintf(
    $db['dsn_template'],
    $db['host'],
    $db['port'],
    $db['database'],
    $db['charset']
);

$pdo = new PDO(
    $dsn,
    $db['username'],
    $db['password'],
    $db['options']
);

return [
    'db' => $db,
    'pdo' => $pdo,
];
