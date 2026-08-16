<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    */

    'default' =>
        env(
            'BROADCAST_CONNECTION',
            'null'
        ),


    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    */

    'connections' => [

        /*
        |--------------------------------------------------------------------------
        | Laravel Reverb
        |--------------------------------------------------------------------------
        */

        'reverb' => [
            'driver' => 'reverb',

            'key' =>
                env('REVERB_APP_KEY'),

            'secret' =>
                env('REVERB_APP_SECRET'),

            'app_id' =>
                env('REVERB_APP_ID'),

            'options' => [
                'host' =>
                    env('REVERB_HOST'),

                'port' =>
                    env(
                        'REVERB_PORT',
                        443
                    ),

                'scheme' =>
                    env(
                        'REVERB_SCHEME',
                        'https'
                    ),

                'useTLS' =>
                    env(
                        'REVERB_SCHEME',
                        'https'
                    ) === 'https',
            ],

            'client_options' => [],
        ],


        /*
        |--------------------------------------------------------------------------
        | Pusher Channels
        |--------------------------------------------------------------------------
        |
        | Configuration utilisée actuellement
        | par le temps réel de l'application.
        |
        */

        'pusher' => [
            'driver' =>
                'pusher',

            'key' =>
                env(
                    'PUSHER_APP_KEY'
                ),

            'secret' =>
                env(
                    'PUSHER_APP_SECRET'
                ),

            'app_id' =>
                env(
                    'PUSHER_APP_ID'
                ),

            'options' => [

                /*
                 * Cluster correspondant à l'application
                 * créée dans Pusher.
                 */
                'cluster' =>
                    env(
                        'PUSHER_APP_CLUSTER',
                        'mt1'
                    ),


                /*
                 * Laisser PUSHER_HOST vide avec
                 * le service officiel Pusher.
                 */
                'host' =>
                    env('PUSHER_HOST')
                    ?: 'api-'
                    . env(
                        'PUSHER_APP_CLUSTER',
                        'mt1'
                    )
                    . '.pusher.com',


                'port' =>
                    (int) env(
                        'PUSHER_PORT',
                        443
                    ),


                'scheme' =>
                    env(
                        'PUSHER_SCHEME',
                        'https'
                    ),


                /*
                 * Connexion TLS obligatoire
                 * dans notre configuration production.
                 */
                'useTLS' =>
                    true,
            ],

            'client_options' => [],
        ],


        /*
        |--------------------------------------------------------------------------
        | Ably
        |--------------------------------------------------------------------------
        */

        'ably' => [
            'driver' =>
                'ably',

            'key' =>
                env(
                    'ABLY_KEY'
                ),
        ],


        /*
        |--------------------------------------------------------------------------
        | Log
        |--------------------------------------------------------------------------
        */

        'log' => [
            'driver' =>
                'log',
        ],


        /*
        |--------------------------------------------------------------------------
        | Null
        |--------------------------------------------------------------------------
        */

        'null' => [
            'driver' =>
                'null',
        ],

    ],

];