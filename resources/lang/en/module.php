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
        'invite_user' => 'User invited successfully.',
    ],
    'payment' => [
        'create_stripe_customer' => 'Stripe customer created successfully.',
        'setup_stripe_intent' => 'Stripe setup intent created successfully.',
        'add_stripe_credit_card' => 'Stripe credit card added successfully.',
    ],
    'lead' => [
        'index' => 'Leads list retrieved successfully.',
        'show' => 'Lead details retrieved successfully.',
        'store' => 'Lead created successfully.',
        'update' => 'Lead updated successfully.',
        'destroy' => 'Lead deleted successfully.',
        'status' => [
            'new' => 'New',
            'in_progress' => 'In Progress',
            'converted' => 'Converted',
            'lost' => 'Lost',
            'archived' => 'Archived',
            'follow_up' => 'Follow Up',
            'not_interested' => 'Not Interested',
            'contacted' => 'Contacted',
            'qualified' => 'Qualified',
            'unqualified' => 'Unqualified',
            'pending' => 'Pending',
            'closed' => 'Closed',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
        ],
    ],
];
