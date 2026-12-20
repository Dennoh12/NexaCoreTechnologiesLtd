<?php

return [
    'consumer_key'    => env('MPESA_CONSUMER_KEY', ''),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET', ''),
    'shortcode'       => env('MPESA_SHORTCODE', ''),
    'passkey'         => env('MPESA_PASSKEY', ''),
    'callback_url'    => env('MPESA_CALLBACK_URL', ''),
    // Appended to the callback URL as ?token=… and verified on every callback,
    // since Safaricom does not sign STK Push callbacks.
    'callback_secret' => env('MPESA_CALLBACK_SECRET', ''),
    'environment'     => env('MPESA_ENVIRONMENT', 'sandbox'),
];
