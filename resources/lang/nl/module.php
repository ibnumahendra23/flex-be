<?php

declare(strict_types=1);


return [
    'project' => [
        'index' => 'Projectenlijst succesvol opgehaald.',
        'show' => 'Projectdetails succesvol opgehaald.',
        'store' => 'Project succesvol aangemaakt.',
        'update' => 'Project succesvol bijgewerkt.',
        'destroy' => 'Project succesvol verwijderd.',
        'status' => [
            'active' => 'Actief',
            'inactive' => 'Inactief',
            'archived' => 'Gearchiveerd',
        ],
    ],
    'invoice' => [
        'store' => 'Factuur succesvol aangemaakt.',
        'update' => 'Factuur succesvol bijgewerkt.',
    ],
    'profile' => [
        'show' => 'Profiel succesvol opgehaald.',
        'update' => 'Profiel succesvol bijgewerkt.',
        'request_email_verification' => 'E-mailverificatieverzoek succesvol verzonden.',
        'verify_email_verification' => 'E-mailverificatie succesvol.',
        'destroy' => 'Profiel succesvol verwijderd.',
        'update_package' => 'Pakket succesvol bijgewerkt.',
        'invite_user' => 'Gebruiker succesvol uitgenodigd.',
    ],
    'payment' => [
        'create_stripe_customer' => 'Stripe-klant succesvol aangemaakt.',
        'setup_stripe_intent' => 'Stripe-opzetintentie succesvol aangemaakt.',
        'add_stripe_credit_card' => 'Stripe-creditcard succesvol toegevoegd.',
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
