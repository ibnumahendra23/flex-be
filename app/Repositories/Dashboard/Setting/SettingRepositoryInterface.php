<?php

namespace App\Repositories\Dashboard\Setting;

use App\Models\User;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyInvitation;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\CompanyTeam;
use App\Models\CompanyTeamUser;
use App\Models\CompanyUserRole;
use App\Models\Role;
use App\Models\WorkDay;
use App\Models\CompanyUser;
use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyStatusEnum;
use App\Models\CompanyAgendaColor;
use App\Models\CompanyMailTemplate;
use App\Models\CompanyReputation;
use App\Models\CompanySignature;
use App\Models\Feature;
use App\Models\Permission;
use App\Models\Webhook;
use App\Models\WorkAgreement;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface SettingRepositoryInterface
{
    public function storeCompany(User $data, array $input): Company;
    public function updateCompany(Company $data, array $input): Company;
    public function destroyCompany(Company $data): Company;

    public function indexTeam(Request $request, User $data): LengthAwarePaginator;
    public function showTeam(CompanyTeam $data): CompanyTeam;
    public function storeTeam(Company $data, array $input): CompanyTeam;
    public function updateTeam(CompanyTeam $data, array $input): CompanyTeam;
    public function destroyTeam(CompanyTeam $data): CompanyTeam;
    public function addTeamEmployee(array $input): CompanyTeamUser;
    public function updateEmployeeUser(array $input): User;
    public function removeTeamEmployee(CompanyTeamUser $companyTeamUser, bool $force = false): CompanyTeamUser;
    public function getCompanyTeamUserByIds(array $ids): Collection;

    public function inviteEmployee(Company $company, User $user, array $input, array $validWorkDays): CompanyInvitation;
    public function listEmployeeInvitation(Request $request, Company $company): LengthAwarePaginator;
    public function cancelEmployeeInvitation(CompanyInvitation $data): CompanyInvitation;
    public function resendEmployeeInvitation(CompanyInvitation $data): CompanyInvitation;

    public function listEmployee(Request $request, Company $data): LengthAwarePaginator;
    public function showEmployee(CompanyUser $data): CompanyUser;
    public function updateEmployee(CompanyUser $data, array $input): CompanyUser;
    public function updateEmployeeStatus(CompanyUser $data, array $input): CompanyUser;
    public function destroyEmployee(CompanyUser $companyUser, bool $force = false): CompanyUser;
    public function getCompanyUserByIds(array $ids): Collection;


    public function listWorkDayEmployee(Request $request): LengthAwarePaginator;
    public function listRoleEmployee(Request $request, Company $data): LengthAwarePaginator;
    public function storeRoleEmployee(array $request): CompanyUserRole;
    public function updateRoleEmployee($data, array $request): CompanyUserRole;
    public function destroyRoleEmployee(CompanyUserRole $role): CompanyUserRole;
    public function getCompanyRoleByIds(array $ids): Collection;

    public function listCompanyRolePermissions(): Collection;
    public function listRolePermission(): Collection;
    public function updateRolePermission($request): bool;

    public function listCompanyAgenda(Request $request, Company $data): LengthAwarePaginator;
    public function storeCompanyAgenda(Company $data, array $input): Collection;
    public function createDefaultAgenda(Company $data): Collection;
    public function createDefaultAgendaColor(Company $company): Collection;
    public function listCompanyAgendaColor(Request $request, Company $company): LengthAwarePaginator;
    public function updateCompanyAgendaColor(Company $company, array $input): LengthAwarePaginator;


    public function assignDefaultRoleToCompanyUser(Company $data): Company;
    public function createDefaultRolePermission(Company $company): bool;

    public function showCompanyWorkAgreements(Company $company): WorkAgreement;
    public function updateCompanyWorkAgreements(WorkAgreement $workAgreement, array $input): WorkAgreement;

    public function listAttachments(Request $request, Company $company): LengthAwarePaginator;
    public function storeAttachments(Company $company, array $input): Collection;
    public function destroyAttachments(Company $company, array $input): Collection;

    public function listMailTemplates(Request $request, Company $company): LengthAwarePaginator;
    public function updateMailTemplates(Company $company, array $input): CompanyMailTemplate;
    public function createDefaultMailTemplate(Company $company): Collection;

    public function listSignature(Request $request, Company $company): LengthAwarePaginator;
    public function updateSignature(Company $company, array $input): CompanySignature;
    public function createDefaultSignature(Company $company): CompanySignature;

    public function createDefaultWorkAgreement(Company $company): WorkAgreement;
    public function createDefaultReputation(Company $company): CompanyReputation;

    public function listReputation(Company $company): CompanyReputation;
    public function updateReputation(Company $company, array $input): CompanyReputation;

    public function listPermissions(): Collection;
    public function listUserRolePermissions(): Collection;


    public function listWebhook($company, $request): LengthAwarePaginator;
    public function storeWebhook($company, $request): Webhook;
    public function updateWebhook($company, $webhook, $request): Webhook;
    public function destroyWebhook(Webhook $webhook, bool $force = false): Webhook;
    public function getWebhookByIds(array $ids): Collection;

    public function createDefaultPipelineCard(Company $company);
}
