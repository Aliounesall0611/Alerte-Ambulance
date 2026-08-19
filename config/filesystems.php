<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    */

    'default' => env(
        'FILESYSTEM_DISK',
        'local'
    ),


    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        /*
        |--------------------------------------------------------------------------
        | LOCAL PRIVÉ
        |--------------------------------------------------------------------------
        |
        | Aucun accès HTTP direct.
        |
        | Les URL temporaires locales ne sont pas utilisées
        | par l'application actuelle.
        |
        */

        'local' => [
            'driver' => 'local',

            'root' => env(
                'LOCAL_FILESYSTEM_ROOT',
                storage_path('app/private')
            ),

            /*
             * Sécurité :
             * ne pas enregistrer les routes HTTP temporaires
             * GET/PUT storage/{path}.
             */
            'serve' => false,

            'throw' => false,

            'report' => false,
        ],


        /*
        |--------------------------------------------------------------------------
        | PUBLIC
        |--------------------------------------------------------------------------
        |
        | Fichiers explicitement publics uniquement.
        |
        */

        'public' => [
            'driver' => 'local',

            'root' => env(
                'PUBLIC_FILESYSTEM_ROOT',
                storage_path('app/public')
            ),

            'url' =>
                rtrim(
                    env(
                        'APP_URL',
                        'http://localhost'
                    ),
                    '/'
                )
                . '/storage',

            'visibility' =>
                'public',

            'throw' =>
                false,

            'report' =>
                false,
        ],


        /*
        |--------------------------------------------------------------------------
        | S3 / STOCKAGE OBJET
        |--------------------------------------------------------------------------
        */

        's3' => [
            'driver' => 's3',

            'key' =>
                env(
                    'AWS_ACCESS_KEY_ID'
                ),

            'secret' =>
                env(
                    'AWS_SECRET_ACCESS_KEY'
                ),

            'region' =>
                env(
                    'AWS_DEFAULT_REGION'
                ),

            'bucket' =>
                env(
                    'AWS_BUCKET'
                ),

            'url' =>
                env(
                    'AWS_URL'
                ),

            'endpoint' =>
                env(
                    'AWS_ENDPOINT'
                ),

            'use_path_style_endpoint' =>
                env(
                    'AWS_USE_PATH_STYLE_ENDPOINT',
                    false
                ),

            'throw' =>
                false,

            'report' =>
                false,
        ],
    ],


    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Seul le disque public est lié au web.
    |
    */

    'links' => [

        public_path('storage') =>
            env(
                'PUBLIC_FILESYSTEM_ROOT',
                storage_path('app/public')
            ),

    ],

];