<?php

namespace App\Services\Dashboard;

use App\DTOs\Dashboard\Profile\RequestEmailVerificationDTO;
use App\DTOs\Dashboard\Profile\ProfileDTO;
use App\DTOs\Dashboard\Profile\VerifyEmailVerificationDTO;
use App\Models\User;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\TranslatableException;
use App\Mail\Auth\EmailVerification;
use Illuminate\Support\Facades\Mail;

class ProfileService
{
    protected $repository;

    public function __construct(ProfileRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function show(): User
    {
        return Auth::user()->load([
            'role',
            'mainCompany'
        ]);
    }

    public function update(ProfileDTO $dto): User
    {
        $user = Auth::user();
        return $this->repository->update($user, $dto);
    }

    public function destroy(): User
    {
        $user = Auth::user();
        return $this->repository->destroy($user);
    }

    public function requestEmailVerification()
    {
        $user = Auth::user();

        if ($user->email_verified_at !== null) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.ALREADY_VERIFIED',
                'api.ERROR.EMAIL.ALREADY_VERIFIED'
            );
        }

        $dto = RequestEmailVerificationDTO::fromRequest();
        Mail::to($user)->queue(new EmailVerification($user));
        return $this->repository->requestEmailVerification($user, $dto);
    }

    public function verifyEmailVerification(VerifyEmailVerificationDTO $dto)
    {
        $user = Auth::user();

        if ($user->email_verified_at !== null) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.ALREADY_VERIFIED',
                'api.ERROR.EMAIL.ALREADY_VERIFIED'
            );
        }

        // Expired code
        if (is_null($user->email_verification_code_expires_at) || now()->gt($user->email_verification_code_expires_at)) {
            $this->requestEmailVerification($user);

            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED',
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED'
            );
        }


        // Code mismatch
        if ($user->email_verification_code !== $dto->email_verification_code) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH',
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH'
            );
        }

        return $this->repository->verifyEmailVerification($user, $dto);
    }
}
