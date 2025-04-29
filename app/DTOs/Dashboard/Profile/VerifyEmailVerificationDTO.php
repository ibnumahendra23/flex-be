<?php

namespace App\DTOs\Dashboard\Profile;

use Carbon\Carbon;

class VerifyEmailVerificationDTO
{
    public function __construct(
        public int $email_verification_code,
        public ?Carbon $email_verification_code_expires_at = null,
        public ?Carbon $email_verified_at = null
    ) {}

    public static function fromRequest(): self
    {
        return new self(
            email_verification_code: request('email_verification_code'),
            email_verification_code_expires_at: now()->addHour(),
            email_verified_at: null
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['email_verification_code'],
            $data['email_verification_code_expires_at'],
            $data['email_verified_at'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'email_verification_code' => null,
            'email_verification_code_expires_at' => null,
            'email_verified_at'                  => now(),
        ];
    }
}
