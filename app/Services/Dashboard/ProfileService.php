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
use App\Repositories\Dashboard\CompanyPackageItem\CompanyPackageItemRepositoryInterface;
use App\Services\StripeService;
use App\Models\CompanyPackageItem;
use App\Models\Company;
use App\Repositories\Dashboard\PackageItem\PackageItemRepositoryInterface;
use Laravel\Cashier\PaymentMethod;
use Laravel\Cashier\Subscription;
use Stripe\SetupIntent;

class ProfileService
{
    protected $repository;
    protected $packageItemRepository;
    protected $companyPackageItemRepository;
    protected $stripeService;

    public function __construct(
        ProfileRepositoryInterface $repository,
        PackageItemRepositoryInterface $packageItemRepository,
        CompanyPackageItemRepositoryInterface $companyPackageItemRepository,
        StripeService $stripeService
    ) {
        $this->repository = $repository;
        $this->packageItemRepository = $packageItemRepository;
        $this->companyPackageItemRepository = $companyPackageItemRepository;
        $this->stripeService = $stripeService;
    }


    public function show(): User
    {
        $user = Auth::user();
        return $user->load([
            'role'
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

    public function requestEmail(): User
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

    public function verifyEmail(VerifyEmailVerificationDTO $dto): User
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

        if ($user->email_verification_code !== $dto->email_verification_code) {
            throw new TranslatableException(
                422,
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH',
                'api.ERROR.EMAIL.VERIFICATION_CODE_MISMATCH'
            );
        }

        return $this->repository->verifyEmail($user, $dto);
    }

    public function createTrial(): Subscription
    {
        $user = Auth::user();

        $activePackageItem = $this->companyPackageItemRepository->findActiveCompanyPackageItem($user->getCompany())
            ?? $this->assignDefaultPackageToUser($user);

        return $this->stripeService->createTrialSubscription($user->getCompany(), $activePackageItem->packageItem);
    }

    public function updatePackage(Request $request): CompanyPackageItem
    {
        $stripe_price_id = $request->input('stripe_price_id');

        return $this->companyPackageItemRepository->update(
            Auth::user()->getCompany(),
            $stripe_price_id,
        );
    }

    public function updatePayment(Request $request): ?PaymentMethod
    {
        return $this->stripeService->updateDefaultPaymentMethod(Auth::user()->getCompany(), $request->input('setup_intent_id'));
    }

    public function createIntent(): SetupIntent
    {
        return $this->stripeService->createIntent(Auth::user()->getCompany());
    }

    protected function assignDefaultPackageToUser(User $user): CompanyPackageItem
    {
        $firstPackageItem = $this->packageItemRepository->findFirstPackageItem();

        if (!$firstPackageItem) {
            throw new TranslatableException(
                422,
                'api.ERROR.NO_PACKAGE_AVAILABLE',
                'api.ERROR.NO_PACKAGE_AVAILABLE'
            );
        }

        return $this->companyPackageItemRepository->assignPackageItemToCompany($user->getCompany(), $firstPackageItem->id);
    }

    public function showCompany(): Company
    {
        $user = Auth::user();
        return $user->getCompany()->load([
            'address',
        ]);
    }

    public function storeCompany(ProfileDTO $dto): Company
    {
        $user = Auth::user();
        return $this->repository->storeCompany($user->getCompany(), $dto);
    }

    public function updateCompany(ProfileDTO $dto): Company
    {
        $user = Auth::user();
        return $this->repository->updateCompany($user->getCompany(), $dto);
    }

    public function destroyCompany(): Company
    {
        $user = Auth::user();
        return $this->repository->destroyCompany($user->getCompany());
    }
}
