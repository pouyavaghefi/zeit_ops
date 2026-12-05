<?php
return [
    'telegram_username' => env('CONTACT_TELEGRAM_USERNAME'),
    'departments' => [
        'general' => ['label' => 'General inquiries', 'email' => env('CONTACT_GENERAL_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-envelope', 'description' => 'Questions about ZeitOps and our products.'],
        'technical' => ['label' => 'Technical support', 'email' => env('CONTACT_TECHNICAL_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-server', 'description' => 'Servers, deployments and infrastructure.'],
        'sales' => ['label' => 'Sales & partnerships', 'email' => env('CONTACT_SALES_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-briefcase', 'description' => 'Plans, business inquiries and partnerships.'],
        'billing' => ['label' => 'Billing & subscriptions', 'email' => env('CONTACT_BILLING_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-credit-card', 'description' => 'Payments, invoices and subscriptions.'],
        'botrider' => ['label' => 'BotRider AI', 'email' => env('CONTACT_BOTRIDER_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-comments', 'description' => 'Chatbots, training and integrations.'],
        'sitepulse' => ['label' => 'SitePulse', 'email' => env('CONTACT_SITEPULSE_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-line-chart', 'description' => 'Analytics, monitoring and insights.'],
        'security' => ['label' => 'Security', 'email' => env('CONTACT_SECURITY_EMAIL', env('CONTACT_EMAIL')), 'icon' => 'fa-shield', 'description' => 'Report security concerns without sharing secrets.'],
    ],
];
