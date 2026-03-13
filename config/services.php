<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

  
    'discord' => [
        'client_id' => '1481876987696910336',
        'client_secret' => 'icdN0IXUhIRSs90dCnAlYHtyP2FHmQjt',
        'redirect' => 'http://127.0.0.1:8000/auth/discord/callback',
    ],

    
    'spotify' => [
        'client_id' => 'fc6116227e9a4174b7fa68de28afbc6c',
        'client_secret' => '7e3c643cfa9e4c78a66b09cb1cb1c1f5',
        'redirect' => 'http://127.0.0.1:8000/auth/spotify/callback',
    ],

];