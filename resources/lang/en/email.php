<?php

declare(strict_types=1);


return [
    'welcome' => 'Welcome to our application!',
    'password_reset' => [
        'subject' => 'Password Reset Request',
        'greeting' => 'Hello, :name!',
        'line1' => 'We received a request to reset your password.',
        'line2' => 'If you did not request this, please ignore this email.',
        'action' => 'Reset Password',
        'thanks' => 'Thank you for using our application!',
    ],
    'verification' => [
        'subject' => 'Email Verification',
        'greeting' => 'Hello, :name!',
        'line1' => 'Please verify your email address by clicking the button below.',
        'action' => 'Verify Email Address',
        'thanks' => 'Thank you for using our application!',
    ],
    'failed' => [
        'already_verified' => 'Your email address is already verified.',
    ],
    'invitation' => [
        'subject' => 'Employee Invitation',
    ],
];
