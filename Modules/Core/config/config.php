<?php

return [
    'name' => 'Core',

    'brand' => [
        'name' => env('BRAND_NAME', 'Wassabii'),
        'tagline' => 'Software · Studio',
        'email' => env('BRAND_EMAIL', 'hello@wassabii.com'),
        'phone' => env('BRAND_PHONE', '+1 (555) 010-2030'),
        'address' => env('BRAND_ADDRESS', "12 Studio Lane\nCairo, Egypt"),
    ],

    // Staff addresses that receive inquiries and client activity. Falls back to all admin users.
    'notify_emails' => array_filter(array_map('trim', explode(',', (string) env('NOTIFY_EMAILS', '')))),

    'currency' => [
        'code' => env('BILLING_CURRENCY', 'USD'),
        'symbol' => env('BILLING_CURRENCY_SYMBOL', '$'),
    ],

    'billing' => [
        'invoice_prefix' => env('INVOICE_PREFIX', 'WSB'),
        'default_tax_rate' => (float) env('DEFAULT_TAX_RATE', 0),
        'payment_terms_days' => (int) env('PAYMENT_TERMS_DAYS', 14),
        'payment_instructions' => env('PAYMENT_INSTRUCTIONS', "Bank transfer to Wassabii Ltd.\nIBAN: XX00 0000 0000 0000\nUse the invoice number as the payment reference."),
    ],

    // Phase templates offered when planning a new project.
    'phase_templates' => [
        'software' => [
            ['Discovery', 'Workshops, requirements and success criteria.'],
            ['Design', 'User flows, UI design and clickable prototype.'],
            ['Build', 'Development in short, reviewable iterations.'],
            ['Testing & QA', 'Functional, device and security testing.'],
            ['Launch & Handover', 'Deployment, training and documentation.'],
        ],
        'studio' => [
            ['Concept', 'Brief, format, guests and run of show.'],
            ['Pre-production', 'Set, equipment, crew and scheduling.'],
            ['Recording', 'Studio sessions, sound and filming.'],
            ['Post-production', 'Editing, mixing, grading and review rounds.'],
            ['Delivery', 'Final exports, publishing and handover.'],
        ],
    ],
];
