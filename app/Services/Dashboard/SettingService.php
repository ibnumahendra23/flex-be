<?php

namespace App\Services\Dashboard;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\TranslatableException;
use Illuminate\Http\Request;
use App\Repositories\Dashboard\CompanyPackageItem\CompanyPackageItemRepositoryInterface;
use App\Services\StripeService;
use App\Models\CompanyPackageItem;
use App\Models\Company;
use App\Models\CompanyTeam;
use App\Repositories\Dashboard\PackageItem\PackageItemRepositoryInterface;
use App\Repositories\Dashboard\Setting\SettingRepositoryInterface;
use Laravel\Cashier\PaymentMethod;
use Laravel\Cashier\Subscription;
use Stripe\SetupIntent;
use Cloudinary\Cloudinary;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

use App\Http\Requests\Dashboard\Company\StoreCompanyRequest;
use App\Http\Requests\Dashboard\Company\UpdateCompanyRequest;

class SettingService
{
    protected $repository;
    protected $packageItemRepository;
    protected $companyPackageItemRepository;
    protected $stripeService;

    public function __construct(
        SettingRepositoryInterface $repository,
        PackageItemRepositoryInterface $packageItemRepository,
        CompanyPackageItemRepositoryInterface $companyPackageItemRepository,
        StripeService $stripeService
    ) {
        $this->repository = $repository;
        $this->packageItemRepository = $packageItemRepository;
        $this->companyPackageItemRepository = $companyPackageItemRepository;
        $this->stripeService = $stripeService;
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

        $user = Auth::user();

        if (!$user->hasCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        $stripe_price_id = $request->input('stripe_price_id');

        return $this->companyPackageItemRepository->update(
            $user->getCompany(),
            $stripe_price_id,
        );
    }

    public function updatePayment(Request $request): ?PaymentMethod
    {
        $user = Auth::user();

        if (!$user->hasCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->stripeService->updateDefaultPaymentMethod($user->getCompany(), $request->input('setup_intent_id'));
    }

    public function createIntent(): SetupIntent
    {
        $user = Auth::user();

        if (!$user->hasCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->stripeService->createIntent($user->getCompany());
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

    // ----------------- Company ----------------- \\

    public function showCompany(): Company
    {
        $user = Auth::user();

        if (!$user->hasCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $user->getCompany()->load(['address']);
    }

    public function setupCompany(array $data): Company
    {
        $user = Auth::user();

        if ($user->hasCompany()) {
            throw new TranslatableException(
                422,
                'api.ERROR.COMPANY.ALREADY_EXISTS',
                'api.ERROR.COMPANY.ALREADY_EXISTS'
            );
        }

        $company = $this->repository->storeCompany($user, $data);

        if (request()->hasFile('image') && $company) {
            $cloudinary = new Cloudinary();
            $file = request()->file('image');
            $upload = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                'folder' => 'company_logo',
                'public_id' => $company->id,
                'overwrite' => true,
            ]);

            $data['logo_url'] = $upload['secure_url'] ?? null;
            $data['logo_public_id'] = $upload['public_id'] ?? null;
        }

        $company->stripeCreateCustomer();

        return $company->fresh(['address']);
    }

    public function updateCompany(array $data): Company
    {
        $user = Auth::user();

        if (!$user->hasCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        if (request()->hasFile('image')) {
            $cloudinary = new Cloudinary();
            $file = request()->file('image');
            $upload = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                'folder' => 'company_logo',
                'public_id' => $user->getCompany()->id,
                'overwrite' => true,
            ]);

            $data['logo_url'] = $upload['secure_url'] ?? null;
            $data['logo_public_id'] = $upload['public_id'] ?? null;
        }

        return $this->repository->updateCompany($user->getCompany(), $data);
    }

    public function destroyCompany(): Company
    {
        $user = Auth::user();
        return $this->repository->destroyCompany($user->getCompany());
    }

    // ----------------- Team ----------------- \\
    public function indexTeam(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        return $this->repository->indexTeam($request, $user);
    }

    public function showTeam(CompanyTeam $data): CompanyTeam
    {
        return $this->repository->showTeam($data);
    }

    public function storeTeam(array $input): CompanyTeam
    {
        $user = Auth::user();
        $company = $user->getCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->repository->storeTeam($company, $input);
    }

    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam
    {
        $user = Auth::user();
        return $this->repository->updateTeam($data, $input);
    }

    public function destroyTeam(CompanyTeam $data): CompanyTeam
    {
        $user = Auth::user();
        return $this->repository->destroyTeam($data);
    }
}
