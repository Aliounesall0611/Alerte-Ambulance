<?php

use Illuminate\Support\Str;
use Pdo\Mysql;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection
    |--------------------------------------------------------------------------
    */

    'default' => env('DB_CONNECTION', 'sqlite'),


    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env(
                'DB_DATABASE',
                database_path('database.sqlite')
            ),
            'prefix' => '',
            'foreign_key_constraints' => env(
                'DB_FOREIGN_KEYS',
                true
            ),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
            'transaction_mode' => 'DEFERRED',
        ],


        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env(
                'DB_COLLATION',
                'utf8mb4_unicode_ci'
            ),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,

            'options' =>
                extension_loaded('pdo_mysql')
                    ? array_filter([
                        Mysql::ATTR_SSL_CA =>
                            env('MYSQL_ATTR_SSL_CA'),
                    ])
                    : [],
        ],


        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env(
                'DB_COLLATION',
                'utf8mb4_unicode_ci'
            ),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,

            'options' =>
                extension_loaded('pdo_mysql')
                    ? array_filter([
                        Mysql::ATTR_SSL_CA =>
                            env('MYSQL_ATTR_SSL_CA'),
                    ])
                    : [],
        ],


        /*
        |--------------------------------------------------------------------------
        | PostgreSQL / Supabase
        |--------------------------------------------------------------------------
        |
        | En production :
        |
        | DB_CONNECTION=pgsql
        |
        | Pour Supabase sur un environnement IPv4 :
        | privilégier le Session Pooler indiqué dans le panneau Connect.
        |
        | Le port est généralement 5432 pour le Session Pooler.
        |
        */

        'pgsql' => [
            'driver' => 'pgsql',

            /*
             * Si DB_URL est renseigné, Laravel peut utiliser
             * directement l'URL de connexion Supabase.
             */
            'url' => env('DB_URL'),

            'host' => env(
                'DB_HOST',
                '127.0.0.1'
            ),

            'port' => env(
                'DB_PORT',
                '5432'
            ),

            'database' => env(
                'DB_DATABASE',
                'laravel'
            ),

            'username' => env(
                'DB_USERNAME',
                'root'
            ),

            'password' => env(
                'DB_PASSWORD',
                ''
            ),

            'charset' => env(
                'DB_CHARSET',
                'utf8'
            ),

            'prefix' => '',

            'prefix_indexes' => true,

            /*
             * Ton application utilise actuellement
             * le schéma public.
             *
             * On ne le change pas à ce stade,
             * car toutes tes migrations et tables
             * existantes y sont déjà installées.
             */
            'search_path' => env(
                'DB_SEARCH_PATH',
                'public'
            ),

            /*
             * En local "prefer" reste pratique.
             *
             * En production Supabase, configure :
             *
             * DB_SSLMODE=require
             */
            'sslmode' => env(
                'DB_SSLMODE',
                'prefer'
            ),
        ],


        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env(
                'DB_DATABASE',
                'laravel'
            ),
            'username' => env(
                'DB_USERNAME',
                'root'
            ),
            'password' => env(
                'DB_PASSWORD',
                ''
            ),
            'charset' => env(
                'DB_CHARSET',
                'utf8'
            ),
            'prefix' => '',
            'prefix_indexes' => true,
        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | Migration Repository
    |--------------------------------------------------------------------------
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],


    /*
    |--------------------------------------------------------------------------
    | Redis
    |--------------------------------------------------------------------------
    */

    'redis' => [

        'client' => env(
            'REDIS_CLIENT',
            'phpredis'
        ),

        'options' => [
            'cluster' => env(
                'REDIS_CLUSTER',
                'redis'
            ),

            'prefix' => env(
                'REDIS_PREFIX',

                Str::slug(
                    (string) env(
                        'APP_NAME',
                        'laravel'
                    )
                )
                . '-database-'
            ),

            'persistent' =>
                env(
                    'REDIS_PERSISTENT',
                    false
                ),
        ],


        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env(
                'REDIS_HOST',
                '127.0.0.1'
            ),
            'username' =>
                env('REDIS_USERNAME'),
            'password' =>
                env('REDIS_PASSWORD'),
            'port' => env(
                'REDIS_PORT',
                '6379'
            ),
            'database' => env(
                'REDIS_DB',
                '0'
            ),
            'max_retries' => env(
                'REDIS_MAX_RETRIES',
                3
            ),
            'backoff_algorithm' => env(
                'REDIS_BACKOFF_ALGORITHM',
                'decorrelated_jitter'
            ),
            'backoff_base' => env(
                'REDIS_BACKOFF_BASE',
                100
            ),
            'backoff_cap' => env(
                'REDIS_BACKOFF_CAP',
                1000
            ),
        ],


        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env(
                'REDIS_HOST',
                '127.0.0.1'
            ),
            'username' =>
                env('REDIS_USERNAME'),
            'password' =>
                env('REDIS_PASSWORD'),
            'port' => env(
                'REDIS_PORT',
                '6379'
            ),
            'database' => env(
                'REDIS_CACHE_DB',
                '1'
            ),
            'max_retries' => env(
                'REDIS_MAX_RETRIES',
                3
            ),
            'backoff_algorithm' => env(
                'REDIS_BACKOFF_ALGORITHM',
                'decorrelated_jitter'
            ),
            'backoff_base' => env(
                'REDIS_BACKOFF_BASE',
                100
            ),
            'backoff_cap' => env(
                'REDIS_BACKOFF_CAP',
                1000
            ),
        ],

    ],

];