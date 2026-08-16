<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Session Driver
    |--------------------------------------------------------------------------
    |
    | En local, SESSION_DRIVER peut rester "file".
    |
    | En production sur Render, utiliser de préférence :
    |
    | SESSION_DRIVER=database
    |
    | afin que les sessions ne dépendent pas du disque éphémère
    | de l'instance.
    |
    */

    'driver' => env('SESSION_DRIVER', 'file'),


    /*
    |--------------------------------------------------------------------------
    | Session Lifetime
    |--------------------------------------------------------------------------
    */

    'lifetime' => (int) env(
        'SESSION_LIFETIME',
        120
    ),

    'expire_on_close' => env(
        'SESSION_EXPIRE_ON_CLOSE',
        false
    ),


    /*
    |--------------------------------------------------------------------------
    | Session Encryption
    |--------------------------------------------------------------------------
    */

    'encrypt' => env(
        'SESSION_ENCRYPT',
        false
    ),


    /*
    |--------------------------------------------------------------------------
    | Session File Location
    |--------------------------------------------------------------------------
    */

    'files' =>
        storage_path(
            'framework/sessions'
        ),


    /*
    |--------------------------------------------------------------------------
    | Session Database Connection
    |--------------------------------------------------------------------------
    |
    | Laisser null utilise la connexion de base de données par défaut.
    |
    */

    'connection' =>
        env('SESSION_CONNECTION'),


    /*
    |--------------------------------------------------------------------------
    | Session Database Table
    |--------------------------------------------------------------------------
    */

    'table' =>
        env(
            'SESSION_TABLE',
            'sessions'
        ),


    /*
    |--------------------------------------------------------------------------
    | Session Cache Store
    |--------------------------------------------------------------------------
    */

    'store' =>
        env('SESSION_STORE'),


    /*
    |--------------------------------------------------------------------------
    | Session Sweeping Lottery
    |--------------------------------------------------------------------------
    */

    'lottery' => [
        2,
        100,
    ],


    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    */

    'cookie' =>
        env(
            'SESSION_COOKIE',

            Str::slug(
                (string) env(
                    'APP_NAME',
                    'laravel'
                )
            )
            . '-session'
        ),


    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path
    |--------------------------------------------------------------------------
    */

    'path' =>
        env(
            'SESSION_PATH',
            '/'
        ),


    /*
    |--------------------------------------------------------------------------
    | Session Cookie Domain
    |--------------------------------------------------------------------------
    |
    | En général, laisser SESSION_DOMAIN vide suffit.
    |
    */

    'domain' =>
        env('SESSION_DOMAIN'),


    /*
    |--------------------------------------------------------------------------
    | HTTPS Only Cookies
    |--------------------------------------------------------------------------
    |
    | Production :
    |
    | SESSION_SECURE_COOKIE=true
    |
    */

    'secure' =>
        env(
            'SESSION_SECURE_COOKIE',
            false
        ),


    /*
    |--------------------------------------------------------------------------
    | HTTP Access Only
    |--------------------------------------------------------------------------
    |
    | Doit rester true.
    |
    */

    'http_only' =>
        env(
            'SESSION_HTTP_ONLY',
            true
        ),


    /*
    |--------------------------------------------------------------------------
    | Same-Site Cookies
    |--------------------------------------------------------------------------
    |
    | "lax" convient à une application Web Laravel classique
    | et apporte une bonne protection CSRF sans casser
    | les navigations normales.
    |
    */

    'same_site' =>
        env(
            'SESSION_SAME_SITE',
            'lax'
        ),


    /*
    |--------------------------------------------------------------------------
    | Partitioned Cookies
    |--------------------------------------------------------------------------
    */

    'partitioned' =>
        env(
            'SESSION_PARTITIONED_COOKIE',
            false
        ),
];