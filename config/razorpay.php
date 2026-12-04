<?php

return [
    'key_id' => env('RAZORPAY_KEY_ID', ''),
    'key_secret' => env('RAZORPAY_KEY_SECRET', ''),

    // Webhook secret from the Razorpay dashboard (optional, but makes funding
    // reliable when the browser never returns from checkout).
    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),

    // Turn off TLS verification only for local development if PHP has no CA bundle.
    'verify_ssl' => env('RAZORPAY_VERIFY_SSL', true),

    // Platform commission in percent — taken from each payment,
    // the remainder goes to the creator.
    'fee_percent' => env('RAZORPAY_FEE_PERCENT', 20),

    'currency' => 'INR',
];
