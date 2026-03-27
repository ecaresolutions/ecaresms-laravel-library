<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ecare SMS API Configuration
    |--------------------------------------------------------------------------
    */
    
    'api_token' => env('ECARE_SMS_API_TOKEN', ''),

    'default_sender_id' => env('ECARE_SMS_SENDER_ID', 'YourName'),

    'base_url_v3' => env('ECARE_SMS_BASE_URL_V3', 'https://send.ecaresms.com/api/v3'),
    
    'base_url_http' => env('ECARE_SMS_BASE_URL_HTTP', 'https://send.ecaresms.com/api/http'),

    'timeout' => env('ECARE_SMS_TIMEOUT', 30),
];