<?php

return [
    /*
    |--------------------------------------------------------------------------
    | RegPlus API (https://registration.vehub.live/RegPlusApi/docs/)
    |--------------------------------------------------------------------------
    */
    'api' => [
        'base_url' => env('REGPLUS_BASE_URL', 'https://regapis.dreamcast.co/api/rest/v1'),
        'event_id' => (int) env('REGPLUS_EVENT_ID'),
        'client_id' => (int) env('REGPLUS_CLIENT_ID'),
        'client_secret' => env('REGPLUS_CLIENT_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Category served by this deployment
    |--------------------------------------------------------------------------
    |
    | Only this RegPlus category (e.g. "Delegate") is offered. Its first active
    | subcategory (ticket) is booked, unless REGPLUS_SUBCATEGORY_ID pins one.
    |
    */
    'category_id' => (int) env('REGPLUS_CATEGORY_ID'),
    'subcategory_id' => env('REGPLUS_SUBCATEGORY_ID') ? (int) env('REGPLUS_SUBCATEGORY_ID') : null,

    /*
    |--------------------------------------------------------------------------
    | Cache TTL for event details, categories and form fields (seconds)
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'ttl' => (int) env('EVENT_CACHE_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Send RegPlus confirmation email / WhatsApp after registration
    |--------------------------------------------------------------------------
    */
    'send_communications' => filter_var(env('REGPLUS_SEND_COMMUNICATIONS', true), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Redirect after successful registration
    |--------------------------------------------------------------------------
    |
    | Used when RegPlus returns no payment link of its own. Empty = thank-you page.
    |
    */
    'payment_link' => env('PAYPAL_PAYMENT_LINK'),
];
