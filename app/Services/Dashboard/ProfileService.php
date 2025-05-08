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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Repositories\Dashboard\UserPackageItem\UserPackageItemRepositoryInterface;
use App\Services\StripeService;
use App\Models\UserPackageItem;
use App\Repositories\Dashboard\PackageItem\PackageItemRepositoryInterface;

class ProfileService
{
    protected $repository;
    protected $packageItemRepository;
    protected $userPackageItemRepository;
    protected $stripeService;

    public function __construct(
        ProfileRepositoryInterface $repository,
        PackageItemRepositoryInterface $packageItemRepository,
        UserPackageItemRepositoryInterface $userPackageItemRepository,
        StripeService $stripeService
    ) {
        $this->repository = $repository;
        $this->packageItemRepository = $packageItemRepository;
        $this->userPackageItemRepository = $userPackageItemRepository;
        $this->stripeService = $stripeService;
    }


    public function show(): User
    {
        return Auth::user()->load([
            'role',
            'mainCompany',
            'userPackageItem.packageItem',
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

    public function requestEmail()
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
        return $this->repository->requestEmail($user, $dto);
    }

    public function verifyEmail(VerifyEmailVerificationDTO $dto)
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
            $this->requestEmail($user);

            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED',
                'api.ERROR.EMAIL.VERIFICATION_CODE_EXPIRED'
            );
        }

        if ($user->email_verification_code !== $dto->email_verification_code) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH',
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH'
            );
        }

        return $this->repository->verifyEmail($user, $dto);
    }

    public function updatePackage(Request $request): User
    {
        $user = Auth::user();
        $stripe_price_id = $request->input('stripe_price_id');

        return $this->userPackageItemRepository->update(
            $user,
            $stripe_price_id,
        );
    }

    public function updatePayment(Request $request)
    {
        $user = Auth::user();
        $this->stripeService->updateDefaultPaymentMethod($user, $request->input('setup_intent_id'));
        return $user;
    }

    public function createIntent()
    {
        $intent = $this->stripeService->createIntent(Auth::user());

        return $intent;
    }

    public function createTrial(): User
    {
        $user = Auth::user();

        $activePackageItem = $this->userPackageItemRepository->findActiveUserPackageItem($user)
            ?? $this->assignDefaultPackageToUser($user);

        $this->stripeService->createTrialSubscription($user, $activePackageItem->packageItem);

        return $user;
    }

    protected function assignDefaultPackageToUser(User $user): UserPackageItem
    {
        $firstPackageItem = $this->packageItemRepository->findFirstPackageItem();

        if (!$firstPackageItem) {
            throw new TranslatableException(
                422,
                'api.ERROR.NO_PACKAGE_AVAILABLE',
                'api.ERROR.NO_PACKAGE_AVAILABLE'
            );
        }

        return $this->userPackageItemRepository->assignPackageItemToUser($user, $firstPackageItem->id);
    }

    // public function createTrial()
    // {
    //     $user = Auth::user();

    //     // Step 1: Retrieve the active package for the user
    //     $activePackageItem = $this->repository->findActiveUserPackageItem($user);

    //     // If no active package is found, assign the first package item to the user
    //     if (!$activePackageItem) {
    //         $firstPackageItem = $this->repository->findFirstPackageItem();

    //         if (!$firstPackageItem) {
    //             throw new TranslatableException(
    //                 422,
    //                 'api.ERROR.NO_PACKAGE_AVAILABLE',
    //                 'api.ERROR.NO_PACKAGE_AVAILABLE'
    //             );
    //         }

    //         $activePackageItem = $this->repository->assignPackageItemToUser($user, $firstPackageItem);
    //     }

    //     // Step 2: Create a new subscription with the default payment method
    //     $user->newSubscription('default', $activePackageItem->packageItem->stripe_price_id)
    //         ->trialDays($activePackageItem->packageItem->trial_period)
    //         ->create($user->defaultPaymentMethod()->id);

    //     return $user;
    // }

}
