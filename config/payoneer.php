<?php

return [

    'mode' => env('PAYONEER_MODE', 'sandbox'),

    'sandbox' => [
        'merchant_code' => env('PAYONEER_SANDBOX_MERCHANT_CODE'),
        'api_token'     => env('PAYONEER_SANDBOX_API_TOKEN'),
    ],

    'live' => [
        'merchant_code' => env('PAYONEER_LIVE_MERCHANT_CODE'),
        'api_token'     => env('PAYONEER_LIVE_API_TOKEN'),
    ],

    'webhook_secret' => env('PAYONEER_WEBHOOK_SECRET'),

];
