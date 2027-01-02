<?php

$firebaseCredentials = env('FIREBASE_CREDENTIALS', storage_path('app/private/firebase-service-account.json'));
$firebaseProjectId = env('FIREBASE_PROJECT_ID');
if (! $firebaseProjectId && is_readable($firebaseCredentials)) {
    // U config cache ide samo javni project_id; privatni ključ ostaje u svojoj datoteci (izvan gita).
    $firebaseProjectId = json_decode(file_get_contents($firebaseCredentials), true)['project_id'] ?? null;
}

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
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

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
    ],

    // Sign in with Apple (web: Services ID, iOS aplikacija: bundle ID). Ključ .p8 izvan gita.
    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID'),
        'bundle_id' => env('APPLE_BUNDLE_ID', 'app.placko.mobile'),
        'team_id' => env('APPLE_TEAM_ID'),
        'key_id' => env('APPLE_KEY_ID'),
        'key_path' => env('APPLE_KEY_PATH', storage_path('app/private/apple-signin.p8')),
    ],

    'firebase' => [
        'project_id' => $firebaseProjectId,
        'credentials' => $firebaseCredentials,
    ],

    // Google AdSense: reklame u aplikaciji za Starter korisnike (partials/reklama-app).
    // Bez ADSENSE_APP_SLOT prikazuje se naš banner "Prijeđi na Pro bez reklama".
    'adsense' => [
        'client' => env('ADSENSE_CLIENT', 'ca-pub-3054841074530422'),
        'app_slot' => env('ADSENSE_APP_SLOT'),
    ],

    'puls' => [
        'veza_tajna' => env('PULS_VEZA_TAJNA'),
    ],

    'turnstile' => [
        'key'    => env('CF_TURNSTILE_SITE_KEY'),
        'secret' => env('CF_TURNSTILE_SECRET_KEY'),
    ],

    // FINA eRačun Middleware radi na istom serveru za sve tvrtke
    'eracun' => [
        'middleware_url' => env('ERACUN_MIDDLEWARE_URL', 'http://localhost:8888'),
    ],
];
