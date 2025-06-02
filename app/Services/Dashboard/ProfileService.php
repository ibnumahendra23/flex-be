<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\TranslatableException;
use App\Mail\Auth\EmailVerification;
use Illuminate\Support\Facades\Mail;

class ProfileService
{
    protected $repository;

    public function __construct(
        ProfileRepositoryInterface $repository,
    ) {
        $this->repository = $repository;
    }

    public function show(): User
    {
        $user = Auth::user();
        return $user->load([
            'role',
        ]);
    }

    public function update(array $data): User
    {
        $user = Auth::user();
        return $this->repository->update($user, $data);
    }

    public function destroy(): User
    {
        $user = Auth::user();
        return $this->repository->destroy($user);
    }

    public function requestEmail(): array
    {
        $user = Auth::user();

        if ($user->email_verified_at !== null) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.ALREADY_VERIFIED',
                'api.ERROR.EMAIL.ALREADY_VERIFIED'
            );
        }

        $data = [
            'email_verification_code' => $user->generateEmailVerificationCode(),
            'email_verification_code_expires_at' => now()->addHour(),
        ];

        $this->repository->update($user, $data);

        Mail::to($user)->queue(new EmailVerification($user));
        return $data;
    }

    public function verifyEmail(array $data): array
    {
        $user = Auth::user();

        if ($user->email_verified_at !== null) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.ALREADY_VERIFIED',
                'api.ERROR.EMAIL.ALREADY_VERIFIED'
            );
        }

        if (is_null($user->email_verification_code_expires_at) || now()->gt($user->email_verification_code_expires_at)) {
            $this->requestEmail($user);

            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED',
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED'
            );
        }

        if ((int)$user->email_verification_code !== (int)$data['email_verification_code']) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH',
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH'
            );
        }

        $data = [
            'email_verified_at' => now(),
            'email_verification_code' => null,
            'email_verification_code_expires_at' => null,
        ];

        $this->repository->update($user, $data);

        return $data;
    }
}
