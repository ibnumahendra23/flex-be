<?php

namespace App\DTOs\Dashboard\Profile;

use Carbon\Carbon;

class RequestEmailVerificationDTO
{
    public function __construct(
        public int $email_verification_code,
        public Carbon $email_verification_code_expires_at,
    ) {}

    public static function fromRequest(): self
    {
        return new self(
            email_verification_code: rand(100000, 999999),
            email_verification_code_expires_at: now()->addHour(),
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['email_verification_code'],
            $data['email_verification_code_expires_at']
        );
    }

    public function toArray(): array
    {
        return [
            'email_verification_code' => $this->email_verification_code,
            'email_verification_code_expires_at' => $this->email_verification_code_expires_at,
        ];
    }
}
