<?php

namespace App\Providers;

use App\Models\Agreement;
use App\Models\Appointment;
use App\Models\Calculator;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyInvitation;
use App\Models\CompanyProduct;
use App\Models\CompanyReputation;
use App\Models\CompanySignature;
use App\Models\CompanyTeam;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\Cost;
use App\Models\Faq;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\Project;
use App\Models\Quote;
use App\Models\RequestFeature;
use App\Models\User;
use App\Models\WorkAgreement;
use App\Policies\AgreementPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\CalculatorPolicy;
use App\Policies\CostPolicy;
use App\Policies\FaqPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\LeadPolicy;
use App\Policies\PipelinePolicy;
use App\Policies\ProductPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\QuotePolicy;
use App\Policies\RequestFeaturePolicy;
use App\Policies\Setting\CompanyAccountPolicy;
use App\Policies\Setting\CompanyAgendaPolicy;
use App\Policies\Setting\CompanyInvitationPolicy;
use App\Policies\Setting\CompanyPolicy;
use App\Policies\Setting\CompanyReputationPolicy;
use App\Policies\Setting\CompanySignaturePolicy;
use App\Policies\Setting\CompanyUserPolicy;
use App\Policies\Setting\CompanyUserRolePolicy;
use App\Policies\Setting\CompanyWorkAgreementPolicy;
use App\Policies\Setting\TeamPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Appointment::class => AppointmentPolicy::class,
        Lead::class => LeadPolicy::class,
        Pipeline::class => PipelinePolicy::class,
        Quote::class => QuotePolicy::class,
        Agreement::class => AgreementPolicy::class,
        Invoice::class => InvoicePolicy::class,
        Cost::class => CostPolicy::class,
        CompanyProduct::class => ProductPolicy::class,
        Project::class => ProjectPolicy::class,
        Calculator::class => CalculatorPolicy::class,
        Faq::class => FaqPolicy::class,
        RequestFeature::class => RequestFeaturePolicy::class,
        Company::class => CompanyPolicy::class,
        CompanyTeam::class => TeamPolicy::class,
        CompanyUser::class => CompanyUserPolicy::class,
        CompanyInvitation::class => CompanyInvitationPolicy::class,
        CompanyUserRole::class => CompanyUserRolePolicy::class,
        // User::class => CompanyAccountPolicy::class,
        CompanySignature::class => CompanySignaturePolicy::class,
        WorkAgreement::class => CompanyWorkAgreementPolicy::class,
        CompanyReputation::class => CompanyReputationPolicy::class,
        CompanyAgenda::class => CompanyAgendaPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Ambil semua permission dari DB
        // $permissions = Permission::all();

        // foreach ($permissions as $permission) {
        //     Gate::define($permission->name, function ($user) use ($permission) {
        //         return $user->hasPermission($permission->name); // trait dipanggil dari $user
        //     });
        // }
    }
}
