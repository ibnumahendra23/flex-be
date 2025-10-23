<?php

declare(strict_types=1);


return [
    'welcome' => 'Welcome to our application!',
    'welcome_user' => [
        'subject' => 'Welcome to :app, :name!',
        'title' => 'Welcome aboard, :name!',
        'intro' => 'Thanks for joining :app. We created your account with :email so you can pick up right where you left off.',
        'action' => 'Open your dashboard',
        'what_next' => "What's next",
        'card_one_headline' => 'Verify your email address',
        'card_one_paragraph' => 'Use the verification code :code to confirm your email and unlock every feature.',
        'card_two_headline' => 'Review your profile details',
        'card_two_paragraph' => 'Name: :name | Phone: :phone | Language: :language',
        'card_three_headline' => 'Start exploring :app',
        'card_three_paragraph' => 'Head over to :url to begin managing your work with :app.',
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
    'reserved' => 'All rights reserved.',
    'subscription' => [
        'unpaid_reminder_subject' => 'Unpaid Subscription Reminder',
    ],
];
