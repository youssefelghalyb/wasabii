<?php

return [
    'name' => 'Outreach',

    /*
    |--------------------------------------------------------------------------
    | Test mode (SAFETY)
    |--------------------------------------------------------------------------
    | This first version only ever delivers to a local test inbox. Every outreach
    | email is re-addressed to OUTREACH_TEST_RECIPIENT and sending is refused when
    | test mode is off, when no test recipient is set, or when the selected mailer
    | is not a local/testing transport.
    */
    'test_mode' => (bool) env('OUTREACH_TEST_MODE', true),
    'test_recipient' => env('OUTREACH_TEST_RECIPIENT', 'developer@example.test'),

    // Mailer used for outreach. Empty = the application's default mailer (MAIL_MAILER).
    'mailer' => env('OUTREACH_MAILER'),

    // SMTP hosts treated as "local" in addition to localhost, *.test, *.local, private IPs and single-label hosts (e.g. mailpit).
    'allowed_mail_hosts' => array_filter(array_map('trim', explode(',', (string) env('OUTREACH_ALLOWED_MAIL_HOSTS', '')))),

    'preview' => [
        'default_days' => (int) env('OUTREACH_PREVIEW_DAYS', 30),
        'rate_limit_per_minute' => (int) env('OUTREACH_PREVIEW_RATE_LIMIT', 60),
    ],

    'import' => [
        'max_rows' => 2000,
        'max_kb' => 5120,
    ],

    /*
    |--------------------------------------------------------------------------
    | AI
    |--------------------------------------------------------------------------
    | The module only talks to Modules\Outreach\AI\Contracts\AIProviderInterface.
    | Keys are read from the environment only and are never stored in the database.
    */
    'ai' => [
        'provider' => env('AI_PROVIDER', 'gemini'),
        'enabled' => (bool) env('AI_ENABLED', true),
        'daily_request_limit' => (int) env('AI_DAILY_REQUEST_LIMIT', 100),
        'max_concurrent_requests' => (int) env('AI_MAX_CONCURRENT_REQUESTS', 2),
        'web_research' => (bool) env('AI_ENABLE_WEB_RESEARCH', true),

        'gemini' => [
            'api_key' => env('GEMINI_API_KEY'),
            // Verify the model is available on your key's free tier: https://ai.google.dev/gemini-api/docs/models
            'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
            'max_retries' => (int) env('GEMINI_MAX_RETRIES', 3),
            'timeout' => (int) env('GEMINI_TIMEOUT', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Web research (separate from AI text generation)
    |--------------------------------------------------------------------------
    | search_provider: "none" (default) or a class implementing SearchProviderInterface
    | registered in OutreachServiceProvider. Website fetching is always SSRF-protected.
    */
    'research' => [
        'search_provider' => env('OUTREACH_SEARCH_PROVIDER', 'none'),
        'max_pages' => (int) env('OUTREACH_MAX_PAGES', 3),
        'timeout' => (int) env('OUTREACH_FETCH_TIMEOUT', 10),
        'max_bytes' => (int) env('OUTREACH_FETCH_MAX_BYTES', 1500000),
        'max_text_chars' => 5000,
    ],
];
