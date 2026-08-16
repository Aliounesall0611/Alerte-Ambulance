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
        */

        'local' => [
            'driver' => 'local',

            'root' => env(
                'LOCAL_FILESYSTEM_ROOT',
                storage_path('app/private')
            ),

            'serve' => true,

            'throw' => false,

            'report' => false,
        ],


        /*
        |--------------------------------------------------------------------------
        | PUBLIC
        |--------------------------------------------------------------------------
        |
        | Local :
        | storage/app/public
        |
        | Production Render :
        | PUBLIC_FILESYSTEM_ROOT peut pointer vers
        | un disque persistant monté.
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

            'visibility' => 'public',

            'throw' => false,

            'report' => false,
        ],


        /*
        |--------------------------------------------------------------------------
        | S3 / STOCKAGE OBJET
        |--------------------------------------------------------------------------
        |
        | Peut être utilisé plus tard avec AWS S3,
        | Cloudflare R2, MinIO ou un service compatible S3.
        |
        */

        's3' => [
            'driver' => 's3',

            'key' =>
                env('AWS_ACCESS_KEY_ID'),

            'secret' =>
                env('AWS_SECRET_ACCESS_KEY'),

            'region' =>
                env('AWS_DEFAULT_REGION'),

            'bucket' =>
                env('AWS_BUCKET'),

            'url' =>
                env('AWS_URL'),

            'endpoint' =>
                env('AWS_ENDPOINT'),

            'use_path_style_endpoint' =>
                env(
                    'AWS_USE_PATH_STYLE_ENDPOINT',
                    false
                ),

            'throw' => false,

            'report' => false,
        ],
    ],


    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [

        public_path('storage') =>
            env(
                'PUBLIC_FILESYSTEM_ROOT',
                storage_path('app/public')
            ),

    ],

];