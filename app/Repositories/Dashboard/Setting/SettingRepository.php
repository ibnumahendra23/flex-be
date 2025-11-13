<?php

namespace App\Repositories\Dashboard\Setting;

use App\Enums\AgreementPaymentMethodEnum;
use App\Enums\AgreementPaymentStatusEnum;
use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyRoleEnum;
use App\Enums\CompanyStatusEnum;
use App\Models\User;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyTeam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\CompanyInvitation;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\WorkDay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\CompanyRoleHelper;
use App\Enums\CompanyUserStatusEnum;
use App\Enums\RoleEnum;
use App\Models\CompanyAgendaColor;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Enums\EmployeeStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Models\CompanyMailTemplate;
use App\Models\CompanyReputation;
use App\Models\CompanyRolePermission;
use App\Models\CompanySignature;
use App\Models\Feature;
use App\Models\Permission;
use App\Models\PipelineCard;
use App\Models\Webhook;
use App\Models\WorkAgreement;
use App\Models\WorkAgreementExclusion;
use App\Models\WorkAgreementPayment;
use App\Models\WorkAgreementPaymentTerm;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class SettingRepository implements SettingRepositoryInterface
{
    public function storeCompany(User $data, array $input): Company
    {
        $addressData = $input['address'] ?? null;
        unset($input['address']);

        $company = Company::create($input);

        DB::table('company_users')->insert([
            'id' => (string) Str::uuid(),
            'company_id' => $company->id,
            'user_id' => $data->id,
            'is_main' => true,
            'is_owner' => true,
            'status' => CompanyStatusEnum::ACTIVE->value,
            'joined_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($addressData) {
            $company->company_addresses()->create($addressData);
        }

        return $company->fresh(['company_addresses']);
    }

    public function updateCompany(Company $data, array $input): Company
    {
        $data->update($input);

        if (!empty($input['address'])) {
            $data->company_addresses()->updateOrCreate([], $input['address']);
        }

        return $data->fresh(['company_addresses']);
    }

    public function destroyCompany(Company $data): Company
    {
        $data->delete();
        return $data;
    }

    // ----------------- Team ----------------- \\
    public function indexTeam(Request $request, User $data): LengthAwarePaginator
    {
        return $data->companies()->first()->company_teams()
            ->when($request->input('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('search') . '%');
            })
            ->when($request->input('type'), function ($query) use ($request) {
                $query->where('type', $request->input('type'));
            })
            ->latest()
            ->paginate($request->input('per_page', 10));
    }

    public function showTeam(CompanyTeam $data): CompanyTeam
    {
        return $data->load(['company_team_users.company_user']);
    }

    public function storeTeam(Company $data, array $input): CompanyTeam
    {
        $team = $data->company_teams()->create($input);

        return $team;
    }

    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam
    {
        $data->update($input);

        return $data;
    }

    public function destroyTeam(CompanyTeam $data): CompanyTeam
    {
        $data->delete();
        return $data;
    }

    public function listEmployeeInvitation(Request $request, Company $company): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query =  $company->company_invitations()
            ->with(['roles'])
            ->when($request->input('search'), function ($query) use ($request, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->filter($filters);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function inviteEmployee(Company $company, User $invitedBy, array $input, array $validWorkDays): CompanyInvitation
    {
        return DB::transaction(function () use ($company, $invitedBy, $input, $validWorkDays) {
            $email = strtolower($input['email']);

            $invitation = $company->company_invitations()->create([
                'invited_by' => $invitedBy->id,
                'name' => $input['name'],
                'email' => $email,
                'phone' => $input['phone'],
                'status' => CompanyInvitationStatusEnum::INVITED->value,
                'token' => Str::random(64),
                'company_user_role_id' => $input['company_user_role_id'],
                'work_days' => json_encode($validWorkDays),
                'start_time' => $input['start_time'],
                'end_time' => $input['end_time'],
                'expired_at' => now()->addDays(14),
                'day_rate' => $input['day_rate'],
            ]);

            return $invitation;
        });
    }

    public function resendEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        $invitation->update([
            'status' => CompanyInvitationStatusEnum::RESENT->value,
            'token' => Str::random(64),
            'expired_at' => now()->addDays(14),
        ]);
        return $invitation;
    }

    public function cancelEmployeeInvitation(CompanyInvitation $invitation): CompanyInvitation
    {
        DB::transaction(function () use ($invitation) {
            $invitation->update(['status' => CompanyInvitationStatusEnum::CANCELLED->value]);

            $user = User::where('email', $invitation->email)->first();
            if ($user) {
                $companyUser = CompanyUser::where('user_id', $user->id)
                    ->where('company_id', $invitation->company_id)->first();

                if ($companyUser) {
                    $companyUser->work_days()->delete();
                    $companyUser->delete();
                }

                if (!CompanyUser::where('user_id', $user->id)->exists()) {
                    $user->delete();
                }
            }
        });

        return $invitation;
    }

    public function assignDefaultRoleToCompanyUser(Company $company): Company
    {
        $defaultRoles = CompanyRoleHelper::defaultRoles();

        $company->company_user_roles()->createMany($defaultRoles);

        $adminRole = CompanyUserRole::where('company_id', $company->id)
            ->where('name', CompanyRoleEnum::Owner->value)
            ->firstOrFail();

        $admin = CompanyUser::where('company_id', $company->id)->where('is_owner', true)->firstOrFail();
        $admin->company_user_role_id = $adminRole->id;
        $admin->save();

        return $company;
    }


    public function listEmployee(Request $request, Company $company): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query =  $company->company_users()
            ->with(['user', 'company_user_role'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->filter($filters);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function showEmployee(CompanyUser $data): CompanyUser
    {
        return $data->load(['user', 'company_user_role', 'work_days']);
    }

    public function updateEmployee(CompanyUser $data, array $input): CompanyUser
    {
        $data->update([
            'company_user_role_id' => $input['company_user_role_id'],
            'start_time' => $input['start_time'],
            'end_time' => $input['end_time'],
        ]);

        if (isset($input['work_days'])) {
            $data->work_days()->delete();
            foreach ($input['work_days'] as $day) {
                $data->work_days()->create([
                    'day' => $day['day'],
                    'start_time' => $day['start_time'],
                    'end_time' => $day['end_time'],
                ]);
            }
        }

        return $data->load(['user', 'company_user_role', 'work_days']);
    }
    public function destroyEmployee(CompanyUser $companyUser, bool $force = false): CompanyUser
    {
        if ($force && $companyUser->trashed()) {
            $companyUser->forceDelete();
        } else {
            $companyUser->delete();
        }

        return $companyUser;
    }

    public function getCompanyUserByIds(array $ids): Collection
    {
        return CompanyUser::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function updateEmployeeStatus(CompanyUser $data, array $input): CompanyUser
    {
        $data->update([
            'status' => EmployeeStatusEnum::from($input['status'])->value,
        ]);

        return $data;
    }


    public function listWorkDayEmployee(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        return WorkDay::paginate($perPage);
    }

    public function listRoleEmployee(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $search  = $request->input('search');

        $query = $company->company_user_roles()
            ->search($search);

        return $query->paginate($perPage);
    }

    public function storeRoleEmployee(array $request): CompanyUserRole
    {
        $user = Auth::user();
        $company = $user->mainCompany();
        return $company->company_user_roles()->create($request);
    }

    public function updateRoleEmployee($data, array $request): CompanyUserRole
    {
        $data->update($request);

        return $data->fresh();
    }
    public function destroyRoleEmployee(CompanyUserRole $role): CompanyUserRole
    {
        $role->delete();

        return $role;
    }

    public function getCompanyRoleByIds(array $ids): Collection
    {
        return CompanyUserRole::whereIn('id', $ids)
            ->get();
    }

    public function addTeamEmployee(array $input): CompanyTeamUser
    {
        $data = [
            'id' => (string) Str::uuid(),
            'company_team_id' => $input['company_team_id'],
            'company_user_id' => $input['company_user_id'],
            'created_at' => now(),
            'updated_at' => now(),
        ];
        $companyTeamUser = CompanyTeamUser::where('company_team_id', $input['company_team_id'])
            ->where('company_user_id', $input['company_user_id'])
            ->withTrashed()
            ->first();

        if ($companyTeamUser) {
            return $companyTeamUser;
        }
        return CompanyTeamUser::create($data);
    }

    public function updateEmployeeUser(array $input): User
    {
        $user = User::findOrFail($input['user_id']);
        $user->name = $input['name'];
        $user->save();

        return $user;
    }

    public function removeTeamEmployee(CompanyTeamUser $companyTeamUser, bool $force = false): CompanyTeamUser
    {
        if ($force && $companyTeamUser->trashed()) {
            $companyTeamUser->forceDelete();
        } else {
            $companyTeamUser->delete();
        }

        return $companyTeamUser;
    }

    public function getCompanyTeamUserByIds(array $ids): Collection
    {
        return CompanyTeamUser::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function listCompanyAgenda(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $company->company_agendas();

        return $query->paginate($perPage);
    }

    public function storeCompanyAgenda(Company $company, array $input): Collection
    {
        DB::transaction(function () use ($company, $input) {
            $companyAgendaIds = collect($input)
                ->filter(fn($value) => !empty($value['id']))
                ->pluck('id')
                ->toArray();

            $company->company_agendas()->whereNotIn('id', $companyAgendaIds)->delete();

            foreach ($input as $value) {
                if (!empty($value['id'])) {
                    $companyAgenda = $company->company_agendas()->find($value['id']);

                    // Update existing agenda
                    $companyAgenda->title = $value['title'];
                    $companyAgenda->start_time = $value['start_time'];
                    $companyAgenda->end_time = $value['end_time'];
                    $companyAgenda->sales_appointment = $value['sales_appointment'];
                    $companyAgenda->executor_appointment = $value['executor_appointment'];
                    $companyAgenda->save();
                } else {
                    $company->company_agendas()->create([
                        'company_id' => $company->id,
                        'title' => $value['title'],
                        'start_time' => $value['start_time'],
                        'end_time' => $value['end_time'],
                        'sales_appointment' => $value['sales_appointment'],
                        'executor_appointment' => $value['executor_appointment'],
                    ]);
                }
            }
        });

        return $company->company_agendas()->get();
    }

    public function createDefaultAgenda(Company $company): Collection
    {
        $defaultAgendas = [
            [
                'id' => (string) Str::uuid(),
                'title' => 'Ochtend',
                'start_time' => "09:00:00",
                'end_time' => "12:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
            [
                'id' => (string) Str::uuid(),
                'title' => 'Middag',
                'start_time' => "13:00:00",
                'end_time' => "17:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
            [
                'id' => (string) Str::uuid(),
                'title' => 'Avond',
                'start_time' => "18:00:00",
                'end_time' => "21:00:00",
                'sales_appointment' => 3,
                'executor_appointment' => 2,
            ],
        ];

        return $company->company_agendas()->createMany($defaultAgendas);
    }

    public function createDefaultAgendaColor(Company $company): Collection
    {
        $defaultAgendas = [
            [
                'id' => (string) Str::uuid(),
                'company_id' => $company->id,
                'title' => 'Kleur voor lege agenda',
                'color' => "#E5DEFF",
            ],
            [
                'id' => (string) Str::uuid(),
                'company_id' => $company->id,
                'title' => 'Kleur voor volle agenda',
                'color' => "#F97316",
            ],
        ];

        return $company->agenda_colors()->createMany($defaultAgendas);
    }

    public function listCompanyAgendaColor(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $company->agenda_colors();

        return $query->paginate($perPage);
    }

    public function updateCompanyAgendaColor(Company $company, array $input): LengthAwarePaginator
    {

        foreach ($input as $value) {
            $agendaColor = CompanyAgendaColor::where('id', $value['id'])
                ->where('company_id', $company->id)
                ->first();

            $agendaColor->color = $value['color'];
            $agendaColor->save();
        };

        return $this->listCompanyAgendaColor(new Request(), $company);
    }

    public function showCompanyWorkAgreements(Company $company): WorkAgreement
    {
        return $company->work_agreement()->with(['payment.terms', 'exclusions'])->first();
    }

    public function updateCompanyWorkAgreements(WorkAgreement $workAgreement, array $input): WorkAgreement
    {
        $user = Auth::user();
        $company = $user->mainCompany();

        // Update field utama
        $workAgreement->warranty = $input['warranty'] ?? $workAgreement->warranty;
        $workAgreement->terms_and_conditions = $input['terms_and_conditions'] ?? $workAgreement->terms_and_conditions;
        $workAgreement->save();

        // ============================
        // Update/Create Payment & Terms
        // ============================
        if (!empty($input['payment'])) {
            $payment = $workAgreement->payment()->first();
            if (!$payment) {
                $payment = $workAgreement->payment()->create([
                    'payment_method'    => $input['payment']['payment_method'],
                    'total_cash'      => $input['payment']['total_cash']
                ]);
            } else {
                $payment->update([
                    'payment_method'    => $input['payment']['payment_method'],
                    'total_cash'      => $input['payment']['total_cash']
                ]);
            }

            // update workAgreement payment terms
            if (!empty($input['payment']['terms'])) {
                $existingTermIds = WorkAgreementPaymentTerm::where('payment_id', $payment->id)->get()->pluck('id')->toArray();
                $updatedTermIds = [];
                foreach ($input['payment']['terms'] as $itemData) {
                    if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = WorkAgreementPaymentTerm::find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedTermIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = WorkAgreementPaymentTerm::create($itemData);
                        $updatedTermIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $termTodelete = array_diff($existingTermIds, $updatedTermIds);
                if (!empty($termTodelete)) {
                    WorkAgreementPaymentTerm::whereIn('id', $termTodelete)->delete();
                }
            }
        }

        // ============================
        // Update/Create Exclusions
        // ============================
        if (array_key_exists('exclusions', $input)) {
            $exclusions = $input['exclusions'] ?? [];
            $existingExclusionIds = $workAgreement->exclusions->pluck('id')->toArray();
            $updatedExclusionsIds = [];

            // If exclusions is an array of strings (not array of arrays)
            if (!empty($exclusions) && is_string(reset($exclusions))) {
                foreach ($exclusions as $exclusionTitle) {
                    // Create new exclusion if not exists
                    $newItem = $workAgreement->exclusions()->create([
                        'company_id' => $company->id,
                        'description' => $exclusionTitle,
                    ]);
                    $updatedExclusionsIds[] = $newItem->id;
                }
            } elseif (!empty($exclusions) && is_array(reset($exclusions))) {
                // Handle array of arrays (old format)
                foreach ($exclusions as $itemData) {
                    if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = $workAgreement->exclusions()->find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedExclusionsIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = $workAgreement->exclusions()->create([
                            'company_id' => $company->id,
                            ...$itemData
                        ]);
                        $updatedExclusionsIds[] = $newItem->id;
                    }
                }
            }

            // Delete items not in the update request (only if exclusions is not empty)
            if (!empty($updatedExclusionsIds)) {
                $exclusionTodelete = array_diff($existingExclusionIds, $updatedExclusionsIds);
                if (!empty($exclusionTodelete)) {
                    $workAgreement->exclusions()->whereIn('id', $exclusionTodelete)->delete();
                }
            } else {
                // If exclusions is empty, delete all
                $workAgreement->exclusions()->delete();
            }
        }

        return $workAgreement->load(['payment.terms', 'exclusions']);
    }

    public function listAttachments(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        switch ($request->input('type')) {
            case 'agreement':
                $query = $company->agreement_attachments();
                break;
            case 'invoice':
                $query = $company->invoice_attachments();
                break;
            case 'quotation':
                $query = $company->quotation_attachments();
                break;
            default:
                throw new TranslatableException(
                    422,
                    'api.ERROR.ATTACHMENT.TYPE_INVALID',
                    'api.ERROR.ATTACHMENT.TYPE_INVALID'
                );
        }

        return $query->paginate($perPage);
    }

    public function storeAttachments(Company $company, array $input): Collection
    {
        $result = collect();

        if (request()->hasFile('attachments')) {
            foreach (request()->file('attachments') as $file) {
                if ($input['type'] === 'agreement') {
                    $attachment = $this->AgreementAttachment($file, $company);
                    $result->push($attachment);
                }
                if ($input['type'] === 'invoice') {
                    $attachment = $this->InvoiceAttachment($file, $company);
                    $result->push($attachment);
                }
                if ($input['type'] === 'quotation') {
                    $attachment = $this->QuotationAttachment($file, $company);
                    $result->push($attachment);
                }
            }
        }

        return $result;
    }

    public function AgreementAttachment($file, $company)
    {
        $attachmentData = FileHelper::uploadFile(
            $file,
            $company->id,
            'agreement_attachments',
            'company',
            null
        );
        $query = $company->agreement_attachments();
        return $query->create([
            'name' => $file->getClientOriginalName(),
            'url' => $attachmentData['url'],
            'path' => $attachmentData['path']
        ]);
    }

    public function InvoiceAttachment($file, $company)
    {
        $attachmentData = FileHelper::uploadFile(
            $file,
            $company->id,
            'invoice_attachments',
            'company',
            null
        );
        $query = $company->invoice_attachments();
        return $query->create([
            'name' => $file->getClientOriginalName(),
            'url' => $attachmentData['url'],
            'path' => $attachmentData['path']
        ]);
    }

    public function QuotationAttachment($file, $company)
    {
        $attachmentData = FileHelper::uploadFile(
            $file,
            $company->id,
            'quotation_attachments',
            'company',
            null
        );
        $query = $company->quotation_attachments();
        return $query->create([
            'name' => $file->getClientOriginalName(),
            'url' => $attachmentData['url'],
            'path' => $attachmentData['path']
        ]);
    }

    public function destroyAttachments(Company $company, array $input): Collection
    {
        $result = collect();

        if (empty($input['ids'])) {
            throw new TranslatableException(
                422,
                'api.ERROR.ATTACHMENT.IDS_REQUIRED',
                'api.ERROR.ATTACHMENT.IDS_REQUIRED'
            );
        }

        foreach ($input['ids'] as $id) {
            switch ($input['type']) {
                case 'agreement':
                    $query = $company->agreement_attachments();
                    break;
                case 'invoice':
                    $query = $company->invoice_attachments();
                    break;
                case 'quotation':
                    $query = $company->quotation_attachments();
                    break;
                default:
                    throw new TranslatableException(
                        422,
                        'api.ERROR.ATTACHMENT.TYPE_INVALID',
                        'api.ERROR.ATTACHMENT.TYPE_INVALID'
                    );
            }
            $item = $query->findOrFail($id);
            FileHelper::deleteMultipleFiles([$item->path]);
            $result->push($item);
            $item->delete();
        }

        return $result;
    }

    public function listMailTemplates(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        switch ($request->input('type')) {
            case 'agreement':
                $query = $company->company_mail_template()->where('type', 'agreement');
                break;
            case 'invoice':
                $query = $company->company_mail_template()->where('type', 'invoice');
                break;
            case 'quotation':
                $query = $company->company_mail_template()->where('type', 'quotation');
                break;
            case 'appointment':
                $query = $company->company_mail_template()->where('type', 'appointment');
                break;
            case 'review':
                $query = $company->company_mail_template()->where('type', 'review');
                break;
            default:
                throw new TranslatableException(
                    422,
                    'api.ERROR.ATTACHMENT.TYPE_INVALID',
                    'api.ERROR.ATTACHMENT.TYPE_INVALID'
                );
        }

        return $query->paginate($perPage);
    }

    public function updateMailTemplates(Company $company, array $input): CompanyMailTemplate
    {

        $mailTemplate = $company->company_mail_template()->where('type', $input['type'])->first();

        $mailTemplate->subject = $input['subject'];
        $mailTemplate->content = $input['content'];
        $mailTemplate->save();

        return $mailTemplate;
    }

    public function listSignature(Request $request, Company $company): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $query = $company->company_signature();

        return $query->paginate($perPage);
    }

    public function updateSignature(Company $company, array $input): CompanySignature
    {

        $signature = $company->company_signature()->first();

        if (!empty($input['attachments']) && request()->hasFile('attachments')) {
            $file = $input['attachments'];
            $attachmentData = FileHelper::uploadFile(
                $file,
                $company->id,
                'signature',
                'company',
                $signature->path
            );
            $signature->update([
                'name' => $file->getClientOriginalName(),
                'url' => $attachmentData['url'],
                'path' => $attachmentData['path']
            ]);
        }
        $signature->signature_name = $input['signature_name'];
        $signature->mail_signature = $input['mail_signature'];
        $signature->save();

        return $signature;
    }

    public function createDefaultMailTemplate(Company $company): Collection
    {
        $mailTemplates = [
            [
                'company_id' => $company->id,
                'type' => 'agreement',
                'subject' => 'Offerte [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],
                
                Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.
                
                Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.
                
                Met vriendelijke groet,
                
                [Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'invoice',
                'subject' => 'Offerte [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],
                
                Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.
                
                Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.
                
                Met vriendelijke groet,
                
                [Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'quotation',
                'subject' => 'Offerte [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],
                
                Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.
                
                Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.
                
                Met vriendelijke groet,
                
                [Bedrijfsnaam]',
            ],
            [
                'company_id' => $company->id,
                'type' => 'appointment',
                'subject' => 'Offerte [Referentie] - [Bedrijfsnaam]',
                'content' => 'Beste [Naam],
                
                Hartelijk dank voor uw interesse in onze dienstverlening. In de bijlage vindt u de offerte voor het besproken project.
                
                Mocht u nog vragen hebben over de offerte, dan horen wij dat graag.
                
                Met vriendelijke groet,
                
                [Bedrijfsnaam]',
            ],
        ];
        return $company->company_mail_template()->createMany($mailTemplates);
    }

    public function createDefaultSignature(Company $company): CompanySignature
    {
        return $company->company_signature()->create([
            'mail_signature' => 'Yours sincerely,
            
[Naam]

[Functie]

[Bedrijfsnaam]

T: [Telefoonnummer]

E: [E-mailadres]

W: [Website]',
            'signature_name' => $company->name,
            'company_id' => $company->id,
        ]);
    }

    public function createDefaultReputation(Company $company): CompanyReputation
    {
        return $company->company_reputation()->create([
            'company_id' => $company->id,
            'delay' => 3,
            'min_display_rating' => 3,
            'subject' => 'Bedankt voor uw feedback',
            'mail_template' => 'Beste [Naam],

Hartelijk dank voor uw feedback. We waarderen uw mening en nemen uw opmerkingen ter harte.

Met vriendelijke groet,
[Bedrijfsnaam]'
        ]);
    }

    public function createDefaultRolePermission(Company $company): bool
    {
        $permissionOwner = [
            'Leads' => [],
            'Pipeline' => [],
            'Planning' => ['Agenda', 'Day Planning'],
            'Sale' => ['Quotation', 'WorkAgreement', 'Invoice', 'Expand', 'Products'],
            'Project' => ['Project Overview', 'Project Calculator'],
            'Help' => ['Faq', 'Support', 'Request Idea'],
            'settings' => [
                'Company',
                'Team',
                'User Overview',
                'User Invitation Overview',
                'Role',
                'Agenda',
                'Account',
                'Standard Attachment',
                'Email Template',
                'Signature',
                'Subscription',
                'Employee Agreement',
                'Reputation Management',
                'Webhooks',
            ],
        ];

        $adminModules = [
            'leads',
            'pipeline',
            'planning.agenda',
            'planning.day_planning',
            'sale.quotation',
            'sale.workagreement',
            'sale.invoice',
            'sale.expand',
            'sale.products',
            'project.project_overview',
            'project.project_calculator',
            'help.faq',
            'help.support',
            'help.request_idea',
            'settings.company',
            'settings.team',
            'settings.user_overview',
            'settings.user_invitation_overview',
            'settings.role',
            'settings.agenda',
            'settings.account',
            'settings.standard_attachment',
            'settings.email_template',
            'settings.signature',
            'settings.employee_agreement',
            'settings.reputation_management',
        ];

        $salesModules = [
            'leads',
            'pipeline',
            'planning.agenda',
            'planning.day_planning',
            'sale.quotation',
            'sale.workagreement',
            'sale.invoice',
            'sale.expand',
            'sale.products',
            'project.project_overview',
            'project.project_calculator',
            'help.faq',
            'help.support',
            'help.request_idea',
            'settings.account',
        ];
        $roles = CompanyUserRole::where('company_id', $company->id)->get();
        foreach ($roles as $role) {
            // owner dapat semua permission
            if ($role->name === 'owner') {
                $allPermissions = Permission::all();

                foreach ($allPermissions as $permission) {
                    CompanyRolePermission::create([
                        'id' => (string) Str::uuid(),
                        'company_user_role_id' => $role->id,
                        'permission_id' => $permission->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // administrator dapat semua permission kecuali
            if ($role->name === 'administrator') {
                foreach ($adminModules as $module) {
                    // Ambil semua permission yang match module + action
                    $permissions = Permission::where('name', 'like', "{$module}.%")->get();

                    foreach ($permissions as $permission) {
                        // Cek apakah sudah ada agar tidak duplicate
                        $exists = CompanyRolePermission::where('company_user_role_id', $role->id)
                            ->where('permission_id', $permission->id)
                            ->exists();

                        if (! $exists) {
                            CompanyRolePermission::create([
                                'id' => (string) Str::uuid(),
                                'company_user_role_id' => $role->id,
                                'permission_id' => $permission->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            // sales dapat permission terbatas
            if ($role->name === 'sales') {
                foreach ($salesModules as $module) {
                    // Ambil semua permission dari module, tapi exclude delete
                    $permissions = Permission::where('name', 'like', "{$module}.%")
                        ->where('name', 'not like', "%.delete")
                        ->get();

                    foreach ($permissions as $permission) {
                        $exists = CompanyRolePermission::where('company_user_role_id', $role->id)
                            ->where('permission_id', $permission->id)
                            ->exists();

                        if (! $exists) {
                            CompanyRolePermission::create([
                                'id' => (string) Str::uuid(),
                                'company_user_role_id' => $role->id,
                                'permission_id' => $permission->id,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        };

        return true;
    }

    public function createDefaultWorkAgreement(Company $company): WorkAgreement
    {
        $WorkAgreement = WorkAgreement::create([
            'company_id' => $company->id,
            'warranty' => 5,
            'terms_and_conditions' => 'All work is carried out according to the applicable regulations and standards. The warranty period is 5 years from the date of completion of the work. Exclusions apply for damage caused by external factors such as weather conditions, misuse, or lack of maintenance.',
        ]);

        $workAgreementExclusion = [
            "Removal of asbestos",
            "Painting work",
            "Plasterwork"
        ];
        foreach ($workAgreementExclusion as $value) {
            WorkAgreementExclusion::create([
                'company_id' => $company->id,
                'work_agreement_id' => $WorkAgreement->id,
                'description' => $value
            ]);
        };
        $workPayment = WorkAgreementPayment::create([
            'company_id' => $company->id,
            'work_agreement_id' => $WorkAgreement->id,
            'payment_method' => AgreementPaymentMethodEnum::BANK_TRANSFER->value,
            'total_cash' => fake()->randomFloat(2, 1000, 10000),
        ]);

        $paymentTerms = [
            [
                'payment_id' => $workPayment->id,
                'description' => 'When work starts',
                'status' => AgreementPaymentStatusEnum::AT_THE_START->value,
                'percentage' => 40,
                'total_price' => $workPayment->total_cash * 0.3,
            ],
            [
                'payment_id' => $workPayment->id,
                'description' => 'During work',
                'status' => AgreementPaymentStatusEnum::DURING_WORK->value,
                'percentage' => 50,
                'total_price' => $workPayment->total_cash * 0.7,
            ],
            [
                'payment_id' => $workPayment->id,
                'description' => 'Upon delivery',
                'status' => AgreementPaymentStatusEnum::UPON_DELIVERY->value,
                'percentage' => 10,
                'total_price' => $workPayment->total_cash * 0.7,
            ],
        ];
        $workPayment->terms()->createMany($paymentTerms);

        return $WorkAgreement;
    }

    public function createDefaultPipelineCard(Company $company)
    {
        $pipelines = [
            [
                'company_id' => $company->id,
                'color' => '#3b82f6',
                'title' => 'Still to call',
                'subject' => 'Still to call',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '1x GGH',
                'subject' => '1x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '2x GGH',
                'subject' => '2x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '3x GGH',
                'subject' => '3x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '4x GGH',
                'subject' => '4x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '5x GGH',
                'subject' => '5x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => '6x GGH',
                'subject' => '6x GGH',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => 'Planned',
                'subject' => 'Planned',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],
            [
                'company_id' => $company->id,
                'color' => '#f59e0b',
                'title' => 'Cancelled',
                'subject' => 'Cancelled',
                'send_email_automatic' => true,
                'category' => 'new_lead',
                'mail_template' => 'Beste [Naam],
                
                Het item is verplaatst naar de fase: [Fase] op [Datum].
                
                Met vriendelijke groet,Jouw team'
            ],

        ];

        $categories = [
            'new_lead' => [
                ...$pipelines,
            ],
            'callback_list' => [
                ...$pipelines,
            ],
            'follow_up_quote' => [
                [
                    'title' => 'Still to call',
                    'subject' => 'Still to call',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    Wij nemen binnenkort contact met u op om uw offerte verder te bespreken.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Re sent',
                    'subject' => 'Re sent',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw offerte is opnieuw verzonden. Gelieve deze te bekijken en ons te laten weten of alles in orde is.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Negotiation',
                    'subject' => 'Negotiation',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    We bevinden ons momenteel in de onderhandelingsfase met betrekking tot uw offerte.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Accepted',
                    'subject' => 'Accepted',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Bedankt! Uw offerte is geaccepteerd. We nemen spoedig contact met u op voor de volgende stappen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Lost',
                    'subject' => 'Lost',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw offerte is helaas niet geaccepteerd. Mocht u nog vragen hebben of een nieuwe offerte willen ontvangen, laat het ons gerust weten.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],

            'follow_up_invoice' => [
                [
                    'title' => 'Still to call',
                    'subject' => 'Still to call',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    We nemen binnenkort contact met u op over de openstaande factuur.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Payment Credited',
                    'subject' => 'Payment Credited',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw betaling is ontvangen. Hartelijk dank voor de snelle afhandeling.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Refuses to pay',
                    'subject' => 'Refuses to pay',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben begrepen dat u de betaling niet wilt uitvoeren. Mocht er iets mis zijn, neem dan gerust contact met ons op om dit te bespreken.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Pay appointment',
                    'subject' => 'Pay appointment',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben een betalingsafspraak ingepland. Dank voor uw medewerking.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Paid',
                    'subject' => 'Paid',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw factuur is volledig betaald. Bedankt voor uw betaling!
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],

            'guaranteed_schedule' => [
                [
                    'title' => 'In te plannen',
                    'subject' => 'In te plannen',
                    'color' => '#3b82f6',
                    'mail_template' => 'Beste [Naam],
                    
                    We zullen binnenkort contact met u opnemen om een afspraak in te plannen voor uw garantieaanvraag.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Called',
                    'subject' => 'Called',
                    'color' => '#10b981',
                    'mail_template' => 'Beste [Naam],
                    
                    We hebben telefonisch contact met u opgenomen in verband met uw garantieaanvraag.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Scheduled',
                    'subject' => 'Scheduled',
                    'color' => '#f59e0b',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw afspraak voor de garantie is ingepland. We zien u graag op de afgesproken datum.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Not resolved',
                    'subject' => 'Not resolved',
                    'color' => '#ef4444',
                    'mail_template' => 'Beste [Naam],
                    
                    Helaas is het probleem nog niet opgelost. We nemen opnieuw contact met u op om dit te verhelpen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
                [
                    'title' => 'Solved',
                    'subject' => 'Solved',
                    'color' => '#22c55e',
                    'mail_template' => 'Beste [Naam],
                    
                    Uw garantieprobleem is succesvol opgelost. Bedankt voor uw geduld en vertrouwen.
                    
                    Met vriendelijke groet,
                    Uw team',
                ],
            ],
        ];
        foreach ($categories as $category => $cards) {
            foreach ($cards as $card) {
                PipelineCard::create([
                    'company_id' => $company->id,
                    'color' => $card['color'],
                    'title' => $card['title'],
                    'subject' => $card['subject'],
                    'send_email_automatic' => true,
                    'category' => $category,
                    'mail_template' => $card['mail_template'],
                ]);
            }
        }
    }

    public function listReputation(Company $company): CompanyReputation
    {
        return $company->company_reputation()->first();
    }

    public function updateReputation(Company $company, array $input): CompanyReputation
    {
        $companyReputation = $company->company_reputation;
        $companyReputation->update($input);

        return $companyReputation;
    }

    public function listPermissions(): Collection
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();
        $packageItem = $company->package_items()->first();
        if ($packageItem) {
            return $packageItem->package->features()->get();
        }
        return collect();
        // return $company->package_items()->first()->package->features()->get();
    }

    public function listCompanyRolePermissions(): Collection
    {
        return Permission::all();
    }

    public function listRolePermission(): Collection
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        $query = CompanyUserRole::query()
            ->where('company_id', $company->id)
            ->with('permissions.permission')
            ->get();

        return $query;
    }

    public function updateRolePermission($request): bool
    {
        $role = CompanyRolePermission::where('company_user_role_id', $request['role_id'])->where('permission_id', $request['permission_id'])->first();

        if ($role) {
            $role->delete();
            return false;
        }

        $role = new CompanyRolePermission();
        $role->company_user_role_id = $request['role_id'];
        $role->permission_id = $request['permission_id'];
        $role->save();
        return true;
    }

    public function listUserRolePermissions(): Collection
    {
        $auth = Auth::user();
        $role = $auth->company_user->company_user_role;

        // Ambil semua permission, misalnya: ["leads.create", "planning.agenda.read", ...]
        $permissions = $role?->permissions()->with('permission')->get()->pluck('permission.name')->toArray() ?? [];

        // Helper: build actions (create, read, update, delete)
        $buildActions = function (string $prefix, array $allPermissions): array {
            $actions = ['create', 'read', 'update', 'delete'];
            $result = [];
            foreach ($actions as $act) {
                $key = $prefix . '.' . $act;
                $result[$act] = in_array($key, $allPermissions);
            }
            return $result;
        };

        $resultPermissions = [];

        foreach ($permissions as $perm) {
            $parts = explode('.', $perm);

            if (count($parts) === 2) {
                // parent tanpa child (contoh: "leads.create")
                [$module, $action] = $parts;

                if (!isset($resultPermissions[$module])) {
                    $resultPermissions[$module] = $buildActions($module, $permissions);
                }
            } elseif (count($parts) === 3) {
                // parent dengan child (contoh: "planning.agenda.create")
                [$parent, $child, $action] = $parts;

                if (!isset($resultPermissions[$parent])) {
                    $resultPermissions[$parent] = [];
                }

                if (!isset($resultPermissions[$parent][$child])) {
                    $resultPermissions[$parent][$child] = $buildActions("$parent.$child", $permissions);
                }
            }
        }

        return collect([
            'role' => $role->name,
            'permissions' => $resultPermissions,
        ]);
    }

    public function listWebhook($company, $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query =  Webhook::where('company_id', $company->id)
            ->with('company')
            ->search($search)
            ->filter($filters);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeWebhook($company, $request): Webhook
    {
        $request['company_id'] = $company->id;
        return Webhook::create($request);
    }

    public function updateWebhook($company, $webhook, $request): Webhook
    {
        $webhook = $this->getWebhookByIds([$webhook->id])->first();
        $webhook->update($request);
        return $webhook;
    }

    public function destroyWebhook(Webhook $webhook, bool $force = false): Webhook
    {
        if ($force && $webhook->trashed()) {
            $webhook->forceDelete();
        } else {
            $webhook->delete();
        }

        return $webhook;
    }

    public function getWebhookByIds(array $ids): Collection
    {
        return Webhook::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
}
