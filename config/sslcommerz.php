<?php

return [
    'store_id' => env('SSLCZ_STORE_ID', ''),
    'store_password' => env('SSLCZ_STORE_PASSWORD', ''),
    'sandbox' => env('SSLCZ_TEST_MODE', true),
    'api_domain' => env('SSLCZ_TEST_MODE', true) ? 'https://sandbox.sslcommerz.com' : 'https://securepay.sslcommerz.com',
    'success_url' => '/payment/sslcommerz/success',
    'failed_url' => '/payment/sslcommerz/fail',
    'cancel_url' => '/payment/sslcommerz/cancel',
    'ipn_url' => '/payment/sslcommerz/ipn',
];
