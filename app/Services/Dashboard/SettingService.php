<?php

namespace App\Services\Dashboard;

use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyStatusEnum;
use App\Enums\CompanyUserStatusEnum;
use App\Enums\RoleEnum;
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
use App\Mail\Auth\EmployeeInvitation;
use App\Models\CompanyAgenda;
use App\Models\CompanyAgendaColor;
use App\Models\CompanyInvitation;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\Role;
use App\Models\WorkDay;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Service for handling company settings, package, payment, and trial logic.
 * All payment and subscription actions are performed on the company entity (not user).
 *
 * - createTrial: Activates a trial subscription for the company using the active or default package.
 * - updatePackage: Updates the company's subscription package.
 * - updatePayment: Attaches and sets a new default payment method for the company.
 * - createIntent: Creates a Stripe SetupIntent for collecting a payment method.
 */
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

    /**
     * Activate a trial subscription for the company.
     * If no active package is found, assign the default package.
     * Throws error if company already has an active or past subscription (trial only once per company).
     * Returns the created Subscription instance.
     */
    public function createTrial(): Subscription
    {
        $user = Auth::user();
        $company = $user->mainCompany();
        if (!$company) {
            throw new TranslatableException(404, 'api.ERROR.COMPANY.NOT_FOUND', 'api.ERROR.COMPANY.NOT_FOUND');
        }
        
        if ($company->subscriptions()->count() > 0) {
            throw new TranslatableException(422, 'api.ERROR.TRIAL_ALREADY_USED', 'api.ERROR.TRIAL_ALREADY_USED');
        }

        $activePackageItem = $this->companyPackageItemRepository->findActiveCompanyPackageItem($company)
            ?? $this->assignDefaultPackageToUser($user);

        $packageItem = $activePackageItem->package_item;
        if (!$packageItem) {
            throw new TranslatableException(422, 'api.ERROR.PACKAGE_ITEM.NOT_FOUND', 'api.ERROR.PACKAGE_ITEM.NOT_FOUND');
        }

        return $this->stripeService->createTrialSubscription($company, $packageItem);
    }

    /**
     * Update the company's subscription package to a new Stripe price ID.
     * Throws if the company does not exist.
     */
    public function updatePackage(Request $request): CompanyPackageItem
    {
        $user = Auth::user();

        if (!$user->mainCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        $package_item_id = $request->input('package_item_id');

        return $this->companyPackageItemRepository->update(
            $user->mainCompany(),
            $package_item_id,
        );
    }

    /**
     * Attach and set a new default payment method for the company using a Stripe SetupIntent ID.
     * Throws if the company does not exist.
     */
    public function updatePayment(Request $request): ?PaymentMethod
    {
        $user = Auth::user();

        if (!$user->mainCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->stripeService->updateDefaultPaymentMethod($user->mainCompany(), $request->input('setup_intent_id'));
    }

    /**
     * Create a Stripe SetupIntent for the company to collect a payment method.
     * Throws if the company does not exist.
     */
    public function createIntent(): SetupIntent
    {
        $user = Auth::user();

        if (!$user->mainCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->stripeService->createIntent($user->mainCompany());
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

        return $this->companyPackageItemRepository->assignPackageItemToCompany($user->mainCompany(), $firstPackageItem->id);
    }

    // ----------------- Company ----------------- \\
    public function showCompany(): Company
    {
        $user = Auth::user();

        $company = $user->mainCompany();
        
        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $company->load(['company_addresses']);
    }

    public function setupCompany(array $data): Company
    {
        $user = Auth::user();

        if ($user->mainCompany()) {
            throw new TranslatableException(
                422,
                'api.ERROR.COMPANY.ALREADY_EXISTS',
                'api.ERROR.COMPANY.ALREADY_EXISTS'
            );
        }

        if (request()->hasFile('image')) {
            $cloudinary = new Cloudinary();
            $file = request()->file('image');
            $upload = $cloudinary->uploadApi()->upload($file->getRealPath(), [
            'folder' => 'company/logo',
            'public_id' => $data['kvk_number'],
            'overwrite' => true,
            ]);
            
            $data['logo_url'] = $upload['secure_url'] ?? null;
            $data['logo_public_id'] = $upload['public_id'] ?? null;
        }
        
        $company = $this->repository->storeCompany($user, $data);
        $this->repository->createDefaultAgenda($company);
        $this->repository->createDefaultAgendaColor($company);
        $company->stripeCreateCustomer();
        $this->repository->assignDefaultRoleToCompanyUser($company);

        return $company->fresh(['company_addresses']);
    }

    public function updateCompany(array $data): Company
    {
        $user = Auth::user();

        if (!$user->mainCompany()) {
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
                'folder' => 'company/logo',
                'public_id' => $user->mainCompany()->kvk,
                'overwrite' => true,
            ]);

            $data['logo_url'] = $upload['secure_url'] ?? null;
            $data['logo_public_id'] = $upload['public_id'] ?? null;
        }

        return $this->repository->updateCompany($user->mainCompany(), $data);
    }

    public function destroyCompany(): Company
    {
        $user = Auth::user();
        return $this->repository->destroyCompany($user->mainCompany());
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
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }
        $existCompanyName = $company->company_teams()->where('name', $input['name'])->first();

        if ($existCompanyName) {
            throw new TranslatableException(
                422,
                'api.ERROR.TEAM.NAME_ALREADY_EXISTS',
                'api.ERROR.TEAM.NAME_ALREADY_EXISTS'
            );
        }

        return $this->repository->storeTeam($company, $input);
    }

    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam
    {
        return $this->repository->updateTeam($data, $input);
    }

    public function destroyTeam(CompanyTeam $data): CompanyTeam
    {
        return $this->repository->destroyTeam($data);
    }

    // ----------------- Invite Employee ----------------- \\
    public function listEmployeeInvitation(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();
        return $this->repository->listEmployeeInvitation($request, $company);
    }


    public function inviteEmployee(array $input): CompanyInvitation
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        $email = strtolower($input['email']);

        if ($company->company_invitations()
            ->where('email', $email)
            ->whereIn('status', [CompanyInvitationStatusEnum::INVITED->value, CompanyInvitationStatusEnum::RESENT->value])
            ->exists()) {
            throw new TranslatableException(
                422,
                'api.ERROR.INVITATION.ALREADY_EXISTS',
                'api.ERROR.INVITATION.ALREADY_EXISTS'
            );
        }

        $existingGlobalUser = User::where('email', $email)->first();
        if ($existingGlobalUser && CompanyUser::where('user_id', $existingGlobalUser->id)->exists()) {
            throw new TranslatableException(
                422,
                'api.ERROR.USER.ALREADY_EXISTS_IN_ANOTHER_COMPANY',
                'api.ERROR.USER.ALREADY_EXISTS_IN_ANOTHER_COMPANY'
            );
        }

        $validWorkDays = WorkDay::whereIn('id', $input['work_days'])->pluck('id')->toArray();
        if (count($validWorkDays) !== count($input['work_days'])) {
            throw new TranslatableException(
                422,
                'api.ERROR.WORKDAY.INVALID',
                'api.ERROR.WORKDAY.INVALID'
            );
        }

        $invitation = $this->repository->inviteEmployee($company, $user, $input, $validWorkDays);

        Mail::to($invitation->email)->queue(new EmployeeInvitation($invitation->id));

        return $invitation;
    }

    public function resendEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        if (!in_array($invitation->status, [
            CompanyInvitationStatusEnum::INVITED->value,
            CompanyInvitationStatusEnum::RESENT->value
        ])) {
            throw new TranslatableException(
                422,
                'api.ERROR.INVITATION.NOT_IN_VALID_STATE',
                'api.ERROR.INVITATION.NOT_IN_VALID_STATE'
            );
        }

        if ($invitation->updated_at->gt(now()->subSeconds(30))) {
            throw new TranslatableException(
                422,
                'api.ERROR.INVITATION.RESEND_COOLDOWN',
                'api.ERROR.INVITATION.RESEND_COOLDOWN'
            );
        }

        $invitation = $this->repository->resendEmployeeInvitation($invitation);

        Mail::to($invitation->email)->queue(new EmployeeInvitation($invitation->id));

        return $invitation;
    }

    public function cancelEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        $this->repository->cancelEmployeeInvitation($invitation);
        return $invitation;
    }


    // ----------------- Employee ----------------- \\
    public function listEmployee(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();    
        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }
        return $this->repository->listEmployee($request, $company);
    }

    public function updateEmployeeStatus(CompanyUser $data, array $input): CompanyUser
    {
        return $this->repository->updateEmployeeStatus($data, $input);
    }

    public function listWorkDayEmployee(Request $request): LengthAwarePaginator
    {
        return $this->repository->listWorkDayEmployee($request);
    }

    public function listRoleEmployee(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND',
            );
        }

        return $this->repository->listRoleEmployee($request, $company);
    }

    public function addTeamEmployee(array $input): CompanyTeamUser
    {
        return $this->repository->addTeamEmployee($input);
    }

    public function updateEmployeeUser(array $input): User
    {
        return $this->repository->updateEmployeeUser($input);
    }

    public function deleteEmployeeUser(User $user): User
    {
        return $this->repository->deleteEmployeeUser($user);
    }

    public function listCompanyAgenda(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND',
            );
        }
        return $this->repository->listCompanyAgenda($request, $company);
    }

    public function storeCompanyAgenda(array $input): Collection
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND',
            );
        }
        return $this->repository->storeCompanyAgenda($company, $input);
    }

    public function listCompanyAgendaColor(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        if (!$company) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND',
            );
        }
        return $this->repository->listCompanyAgendaColor($request, $company);
    }

    // public function updateCompanyAgendaColor(CompanyAgendaColor $agenda, array $input): CompanyAgenda
    // {
    //     $user = Auth::user();
    //     $company = $user->mainCompany();

    //     if (!$company) {
    //         throw new TranslatableException(
    //             404,
    //             'api.ERROR.COMPANY.NOT_FOUND',
    //             'api.ERROR.COMPANY.NOT_FOUND',
    //         );
    //     }
    //     return $this->repository->updateCompanyAgendaColor($agenda, $input);
    // }
}