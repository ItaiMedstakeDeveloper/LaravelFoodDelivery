<?php

return [
    // Provider: wati | waapi | twilio
    'provider' => env('WHATSAPP_PROVIDER', 'twilio'),

    // Shared
    'enabled' => env('WHATSAPP_ENABLED', false),
    'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN'),
    'default_country_code' => env('WHATSAPP_DEFAULT_COUNTRY_CODE', '263'),
    'currency' => env('APP_CURRENCY', '$'),

    // WATI (https://docs.wati.io)
    'wati_client_id' => env('WATI_CLIENT_ID'),
    'wati_token' => env('WATI_TOKEN'),
    'wati_endpoint' => env('WATI_ENDPOINT'),

    // Legacy WaAPI (https://waapi.readme.io)
    'api_token' => env('WHATSAPP_API_TOKEN'),
    'instance_id' => env('WHATSAPP_INSTANCE_ID'),
    'api_base_url' => env('WHATSAPP_API_BASE_URL', 'https://waapi.app/api/v1'),

    // Twilio (https://www.twilio.com/docs/whatsapp)
    'twilio_sid' => env('TWILIO_SID'),
    'twilio_auth_token' => env('TWILIO_AUTH_TOKEN'),
    'twilio_whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
];
