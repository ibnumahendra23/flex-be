<?php

namespace App\Services\Dashboard;

use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyStatusEnum;
use App\Enums\CompanyUserStatusEnum;
use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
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
use App\Models\CompanyAgreementAttachment;
use App\Models\CompanyInvitation;
use App\Models\CompanyMailTemplate;
use App\Models\CompanyReputation;
use App\Models\CompanySignature;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Webhook;
use App\Models\WorkAgreement;
use App\Models\WorkDay;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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
        $this->stripeService->updatePackage($user->mainCompany(), $package_item_id);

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

    public function createCustomerSession(): array
    {
        $user = Auth::user();

        if (!$user->mainCompany()) {
            throw new TranslatableException(
                404,
                'api.ERROR.COMPANY.NOT_FOUND',
                'api.ERROR.COMPANY.NOT_FOUND'
            );
        }

        return $this->stripeService->createCustomerSession($user->mainCompany());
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

        $company = $this->repository->storeCompany($user, $data);

        if (request()->hasFile('image')) {
            $logoData = FileHelper::uploadFile(
                request()->file('image'),
                $company->id,
                'logo',
                'company',
                null
            );

            $company->logo_url = $logoData['url'];
            $company->logo_public_id = $logoData['path'];
            $company->save();
        }

        $this->repository->createDefaultAgenda($company);
        $this->repository->createDefaultAgendaColor($company);
        $this->repository->createDefaultMailTemplate($company);
        $this->repository->createDefaultSignature($company);
        $this->repository->createDefaultWorkAgreement($company);
        $company->stripeCreateCustomer();
        $this->repository->assignDefaultRoleToCompanyUser($company);
        $this->repository->createDefaultReputation($company);
        $this->repository->createDefaultRolePermission($company);
        $this->repository->createDefaultPipelineCard($company);

        return $company->fresh(['company_addresses']);
    }

    public function updateCompany(array $data): Company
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

        if (request()->hasFile('image')) {
            $logoData = FileHelper::uploadFile(
                request()->file('image'),
                $company->id,
                'logo',
                'company',
                $company->logo_public_id
            );

            $data['logo_url'] = $logoData['url'];
            $data['logo_public_id'] = $logoData['path'];
        }

        return $this->repository->updateCompany($company, $data);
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
            ->exists()
        ) {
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

    public function showEmployee(CompanyUser $data): CompanyUser
    {
        return $this->repository->showEmployee($data);
    }

    public function updateEmployee(CompanyUser $data, array $input): CompanyUser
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

        if (isset($input['status'])) {
            $data = $this->repository->updateEmployeeStatus($data, $input);
        } else {
            $data = $this->repository->updateEmployee($data, $input);
        }

        return $data;
    }
    public function destroyEmployee(array $ids): Collection
    {
        $employees = $this->repository->getCompanyUserByIds($ids);
        foreach ($employees as $role) {
            $this->repository->destroyEmployee($role);
        }

        return $employees;
    }


    public function listWorkDayEmployee(Request $request): LengthAwarePaginator
    {
        return $this->repository->listWorkDayEmployee($request);
    }

    public function listCompanyRolePermissions(): Collection
    {
        return $this->repository->listCompanyRolePermissions();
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
    public function storeRoleEmployee(array $input): CompanyUserRole
    {
        return $this->repository->storeRoleEmployee($input);
    }
    public function updateRoleEmployee($data, array $input): CompanyUserRole
    {
        return $this->repository->updateRoleEmployee($data, $input);
    }
    public function destroyRoleEmployee(array $ids): Collection
    {
        $roles = $this->repository->getCompanyRoleByIds($ids);
        foreach ($roles as $role) {
            $this->repository->destroyRoleEmployee($role);
        }

        return $roles;
    }

    public function addTeamEmployee(array $input): CompanyTeamUser
    {
        return $this->repository->addTeamEmployee($input);
    }

    public function updateEmployeeUser(array $input): User
    {
        return $this->repository->updateEmployeeUser($input);
    }

    public function removeTeamEmployee(CompanyTeam $data, array $ids, bool $force = false): Collection
    {
        if (!$data) {
            throw new TranslatableException(
                404,
                'api.ERROR.TEAM.NOT_FOUND',
                'api.ERROR.TEAM.NOT_FOUND',
            );
        }
        $teamUsers = $this->repository->getCompanyTeamUserByIds($ids);
        foreach ($teamUsers as $teamUser) {
            $this->repository->removeTeamEmployee($teamUser, $force);
        }

        return $teamUsers;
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

    public function updateCompanyAgendaColor(array $input): LengthAwarePaginator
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
        return $this->repository->updateCompanyAgendaColor($company, $input);
    }

    public function showCompanyWorkAgreements(): WorkAgreement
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
        return $this->repository->showCompanyWorkAgreements($company);
    }

    public function updateCompanyWorkAgreements(array $input): WorkAgreement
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

        $workAgreement = $this->repository->showCompanyWorkAgreements($company);

        if (!$workAgreement) {
            throw new TranslatableException(
                404,
                'api.ERROR.WORK_AGREEMENT.NOT_FOUND',
                'api.ERROR.WORK_AGREEMENT.NOT_FOUND',
            );
        }

        return $this->repository->updateCompanyWorkAgreements($workAgreement, $input);
    }

    public function listAttachments(Request $request): LengthAwarePaginator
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
        return $this->repository->listAttachments($request, $company);
    }

    public function storeAttachments(array $input): Collection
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
        return $this->repository->storeAttachments($company, $input);
    }

    public function destroyAttachments(array $input): Collection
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

        return $this->repository->destroyAttachments($company, $input);
    }

    public function listMailTemplates(Request $request): LengthAwarePaginator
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
        return $this->repository->listMailTemplates($request, $company);
    }

    public function updateMailTemplates(array $input): CompanyMailTemplate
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

        return $this->repository->updateMailTemplates($company, $input);
    }

    public function listSignature(Request $request): LengthAwarePaginator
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
        return $this->repository->listSignature($request, $company);
    }

    public function updateSignature(array $input): CompanySignature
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

        return $this->repository->updateSignature($company, $input);
    }

    public function listReputation(): CompanyReputation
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
        return $this->repository->listReputation($company);
    }

    public function updateReputation(array $input): CompanyReputation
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

        return $this->repository->updateReputation($company, $input);
    }

    public function listPermissions(): Collection
    {
        return $this->repository->listPermissions();
    }

    public function listRolePermission(): Collection
    {
        return $this->repository->listRolePermission();
    }

    public function updateRolePermission($request): bool
    {
        return $this->repository->updateRolePermission($request);
    }

    public function listUserRolePermissions(): Collection
    {
        return $this->repository->listUserRolePermissions();
    }

    public function listWebhook($request): LengthAwarePaginator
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
        return $this->repository->listWebhook($company, $request);
    }

    public function storeWebhook(array $input): Webhook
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
        return $this->repository->storeWebhook($company, $input);
    }

    public function updateWebhook(Webhook $webhook, array $input): Webhook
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
        return $this->repository->updateWebhook($company, $webhook, $input);
    }

    public function destroyWebhook(array $ids): Collection
    {
        $webhooks = $this->repository->getWebhookByIds($ids);
        foreach ($webhooks as $webhook) {
            $this->repository->destroyWebhook($webhook);
        }

        return $webhooks;
    }
}
