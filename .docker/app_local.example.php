<?php
declare(strict_types=1);

use Cake\Database\Connection;
use Cake\Database\Driver\Postgres;
use function Cake\Core\env;

return [
    'debug' => filter_var(env('DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'Security' => [
        'salt' => env('SECURITY_SALT'),
    ],
    'Datasources' => [
        'default' => [
            'className' => Connection::class,
            'driver' => Postgres::class,
            'host' => env('DB_HOST', 'db'),
            'port' => (int)env('DB_PORT', 5432),
            'username' => env('DB_USER'),
            'password' => env('POSTGRES_PASSWORD'),
            'database' => env('DB_NAME'),
            'persistent' => false,
            'timezone' => 'UTC',
            'encoding' => 'utf8',
            'cacheMetadata' => true,
            'quoteIdentifiers' => false,
            'log' => false,
        ],
    ],
];
