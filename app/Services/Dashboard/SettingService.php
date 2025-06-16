<?php

namespace App\Services\Dashboard;

use App\Enums\CompanyInvitationEnum;
use App\Enums\CompanyStatusEnum;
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
use App\Models\CompanyInvitation;
use App\Models\Role;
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
        // dd($data);
        return $this->repository->destroyTeam($data);
    }

    // ----------------- Invite Employee ----------------- \\
    public function inviteEmployee(array $input)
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

        $email = $input['email'];
        $existingUser = User::where('email', $email)->first(); // Check if user already exists (registered)
        
        if ($existingUser) {
            // Case 1: User sudah register - add to company_user - add company_team_users
            $isUserAlreadyInCompany = $company->users()->where('user_id', $existingUser->id)->exists();
            
            if ($isUserAlreadyInCompany) {
                throw new TranslatableException(
                    422,
                    'api.ERROR.USER.ALREADY_USED_ON_COMPANY',
                    'api.ERROR.USER.ALREADY_USED_ON_COMPANY'
                );
            }

            return DB::transaction(function () use ($company, $existingUser, $input) {
                // Add user to company_users
                $companyUserId = (string) Str::uuid();
                $companyUserData = [
                    'id' => $companyUserId,
                    'company_id' => $company->id,
                    'user_id' => $existingUser->id,
                    'is_main' => true,
                    'is_owner' => false,
                    'status' => CompanyStatusEnum::INVITED->value,
                    'joined_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                DB::table('company_users')->insert($companyUserData);
                $companyUser = (object) $companyUserData;

                // Add user to company_team_users
                DB::table('company_team_users')->insert([
                    'id' => (string) Str::uuid(),
                    'company_team_id' => $input['team_id'],
                    'company_user_id' => $companyUser->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Update user role to employee
                User::where('id', $existingUser->id)->update([
                    'global_role_id' => Role::where('name', RoleEnum::Employee->value)->first()->id
                ]);
                return $existingUser;
            });
        }

        // Case 2: User belum pernah register dan belum di-invite - create invitation dan kirim email
        $validateInput = [
            ...$input,
            'invited_by' => $user->id,
            'name' => $input['name'],
            'phone' => $input['phone'],
            'status' => CompanyInvitationEnum::INVITED->value,
            'token' => Str::random(40),
            'role' => RoleEnum::Employee->value,
        ];
        
        $invitedUser = $this->repository->inviteEmployee($company, $validateInput);
        Mail::to($invitedUser->email)->queue(new EmployeeInvitation($invitedUser));
        
        return $invitedUser;
    }

    public function existEmail(array $input): bool
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        return $company->users()
        ->where('email', $input['email'])
        ->exists();
    }

    public function acceptEmployeeInvitation(array $input): CompanyInvitation
    {
        $data = CompanyInvitation::where('token', $input['token'])
            ->where('status', CompanyInvitationEnum::INVITED->value)
            ->first();
        
        if (!$data) {
            throw new TranslatableException(
                404,
                'api.ERROR.USER.INVITATION_NOT_FOUND',
                'api.ERROR.USER.INVITATION_NOT_FOUND',
            );
        }
        $acceptedUser = $this->repository->acceptEmployeeInvitation($data);

        return $acceptedUser;
    }
    

    public function rejectEmployeeInvitation(array $input): CompanyInvitation
    {
        $data = CompanyInvitation::where('token', $input['token'])
            ->where('status', CompanyInvitationEnum::INVITED->value)
            ->first();
        
        if (!$data) {
            throw new TranslatableException(
                404,
                'api.ERROR.USER.INVITATION_NOT_FOUND',
                'api.ERROR.USER.INVITATION_NOT_FOUND',
            );
        }
        $rejectedUser = $this->repository->rejectEmployeeInvitation($data);

        return $rejectedUser;
    }

    public function cancelEmployeeInvitation(array $input): CompanyInvitation
    {
        $data = CompanyInvitation::where('token', $input['token'])
            ->where('status', CompanyInvitationEnum::INVITED->value)
            ->first();
        
        if (!$data) {
            throw new TranslatableException(
                404,
                'api.ERROR.USER.INVITATION_NOT_FOUND',
                'api.ERROR.USER.INVITATION_NOT_FOUND',
            );
        }
        $rejectedUser = $this->repository->cancelEmployeeInvitation($data);

        return $rejectedUser;
    }

    public function resendEmployeeInvitation(array $input): CompanyInvitation
    {
        $data = CompanyInvitation::where('email', $input['email'])
            ->where('status', CompanyInvitationEnum::INVITED->value)
            ->orWhere('status', CompanyInvitationEnum::RESENDED->value)
            ->first();
        
        if (!$data) {
            throw new TranslatableException(
                404,
                'api.ERROR.USER.INVITATION_NOT_FOUND',
                'api.ERROR.USER.INVITATION_NOT_FOUND',
            );
        }
        $resendUser = $this->repository->resendEmployeeInvitation($data);
        Mail::to($resendUser->email)->queue(new EmployeeInvitation($resendUser));
        return $resendUser;
    }

    public function listEmployeeInvitation(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $company = $user->mainCompany();
        return $this->repository->listEmployeeInvitation($request, $company);
    }
}
