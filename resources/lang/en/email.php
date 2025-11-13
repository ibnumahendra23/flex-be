<?php

declare(strict_types=1);


return [
    'welcome' => 'Welcome to our application!',
    'welcome_user' => [
        'subject' => 'Welcome to :app, :name!',
        'title' => 'Welcome aboard, :name!',
        'intro' => 'Hello :name, thanks for joining :app. Your workspace is ready, and we have linked it to :email so you can jump straight in.',
        'verification_label' => 'Verification code:',
        'verification_value' => ':code',
        'verification_note' => 'Use this code to verify your email and unlock every feature.',
        'action' => 'Open my dashboard',
        'cta_description' => 'Log in now to personalise your experience and complete your company profile.',
        'support_prompt' => 'Need a hand? Email us at :email or call us at :phone.',
        'support_prompt_email_only' => 'Need a hand? Email us at :email.',
        'signoff' => 'Warm regards,',
        'team' => 'The :app Team',
    ],
    'footer' => [
        'visit_us' => 'Visit Us',
        'privacy_policy' => 'Privacy Policy',
        'terms_of_use' => 'Terms of Use',
        'rights_reserved' => 'All Rights Reserved.',
        'no_longer_want' => 'No longer want to receive these emails?',
        'unsubscribe' => 'Unsubscribe',
    ],
    'password_reset' => [
        'subject' => 'Password Reset Request',
        'hello' => 'Hello, :name!',
        'line1' => 'We received a request to reset your password.',
        'line2' => 'If you did not request this, please ignore this email.',
        'action' => 'Reset Password',
        'thanks' => 'Thank you for using our application!',
        'ignore_if_not_you' => 'If you did not request this, you can safely ignore this email.',
    ],
    'verification' => [
        'subject' => 'Email Verification',
        'hello' => 'Hello, :name!',
        'line1' => 'Please verify your email address by clicking the button below.',
        'line2' => 'If you did not create an account, you can ignore this email.',
        'action' => 'Verify Email Address',
        'thanks' => 'Thank you for using our application!',
        'ignore_if_not_you' => 'If you did not expect this verification, you can safely ignore this email.',
    ],
    'failed' => [
        'already_verified' => 'Your email address is already verified.',
    ],
    'invitation' => [
        'subject' => 'Invitation for Employees',
        'hello' => 'Hello :name,',
        'intro' => 'You have been invited to join our team. Click the button below to activate your account.',
        'button' => 'Accept Invitation',
        'outro' => 'Best regards, :app',
        'ignore_if_not_you' => 'If you did not expect this invitation, you can safely ignore this email.',
    ],
    'invoice' => [
        'subject' => 'Your invoice is ready',
        'reminder_subject' => 'Invoice reminder',
    ],
    'agreement' => [
        'subject' => 'Your agreement is ready',
    ],
    'quote' => [
        'subject' => 'Your quotation is ready',
    ],
    'appointment' => [
        'subject' => 'Appointment details',
    ],
    'pipeline' => [
        'subject' => 'Pipeline update',
    ],
    'lead' => [
        'subject' => 'Review request',
    ],
    'reserved' => 'All rights reserved.',
    'subscription' => [
        'unpaid_reminder_subject' => 'Unpaid subscription reminder',
        'invoice_payment_failed_subject' => 'Subscription payment failed',
        'trial_ending_subject' => 'Trial ending soon',
    ],
];
