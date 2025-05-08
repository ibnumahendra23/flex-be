<?php

declare(strict_types=1);


return [
    'project' => [
        'index' => 'Projects list retrieved successfully.',
        'show' => 'Project details retrieved successfully.',
        'store' => 'Project created successfully.',
        'update' => 'Project updated successfully.',
        'destroy' => 'Project deleted successfully.',
        'status' => [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'archived' => 'Archived',
        ],
    ],
    'invoice' => [
        'store' => 'Invoice created successfully.',
        'update' => 'Invoice updated successfully.',
    ],
    'profile' => [
        'show' => 'Profile retrieved successfully.',
        'update' => 'Profile updated successfully.',
        'request_email_verification' => 'Email verification request sent successfully.',
        'verify_email_verification' => 'Email verification successful.',
        'destroy' => 'Profile deleted successfully.',
        'update_package' => 'Package updated successfully.',
    ],
    'payment' => [
        'create_stripe_customer' => 'Stripe customer created successfully.',
        'setup_stripe_intent' => 'Stripe setup intent created successfully.',
        'add_stripe_credit_card' => 'Stripe credit card added successfully.',
    ],
];
