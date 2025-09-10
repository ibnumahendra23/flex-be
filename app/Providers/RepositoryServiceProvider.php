<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Auth\AuthRepository;
use App\Repositories\Auth\AuthRepositoryInterface;
use App\Repositories\Dashboard\Admin\AdminRepository;
use App\Repositories\Dashboard\Admin\AdminRepositoryInterface;
use App\Repositories\Dashboard\Agreement\AgreementRepository;
use App\Repositories\Dashboard\Agreement\AgreementRepositoryInterface;
use App\Repositories\Dashboard\Company\CompanyRepository;
use App\Repositories\Dashboard\Company\CompanyRepositoryInterface;
use App\Repositories\Dashboard\Project\ProjectRepository;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use App\Repositories\Dashboard\Profile\ProfileRepository;
use App\Repositories\Dashboard\Profile\ProfileRepositoryInterface;
use App\Repositories\Dashboard\Payment\PaymentRepository;
use App\Repositories\Dashboard\Payment\PaymentRepositoryInterface;
use App\Repositories\Dashboard\Package\PackageRepository;
use App\Repositories\Dashboard\Package\PackageRepositoryInterface;
use App\Repositories\Dashboard\PackageItem\PackageItemRepository;
use App\Repositories\Dashboard\PackageItem\PackageItemRepositoryInterface;
use App\Repositories\Dashboard\CompanyPackageItem\CompanyPackageItemRepository;
use App\Repositories\Dashboard\CompanyPackageItem\CompanyPackageItemRepositoryInterface;
use App\Repositories\Dashboard\Lead\LeadRepository;
use App\Repositories\Dashboard\Lead\LeadRepositoryInterface;
use App\Repositories\Dashboard\Subscription\SubscriptionRepository;
use App\Repositories\Dashboard\Subscription\SubscriptionRepositoryInterface;
use App\Repositories\Dashboard\Setting\SettingRepository;
use App\Repositories\Dashboard\Setting\SettingRepositoryInterface;
use App\Repositories\Dashboard\LeadAddress\LeadAddressRepository;
use App\Repositories\Dashboard\LeadAddress\LeadAddressRepositoryInterface;
use App\Repositories\Dashboard\Invoice\InvoiceRepository;
use App\Repositories\Dashboard\Invoice\InvoiceRepositoryInterface;
use App\Repositories\Dashboard\Quote\QuoteRepository;
use App\Repositories\Dashboard\Quote\QuoteRepositoryInterface;
use App\Repositories\Dashboard\Appointment\AppointmentRepository;
use App\Repositories\Dashboard\Appointment\AppointmentRepositoryInterface;
use App\Repositories\Dashboard\Calculator\CalculatorRepository;
use App\Repositories\Dashboard\Calculator\CalculatorRepositoryInterface;
use App\Repositories\Dashboard\Cost\CostRepository;
use App\Repositories\Dashboard\Cost\CostRepositoryInterface;
use App\Repositories\Dashboard\Pipeline\PipelineRepository;
use App\Repositories\Dashboard\Pipeline\PipelineRepositoryInterface;
use App\Repositories\Dashboard\Product\ProductRepository;
use App\Repositories\Dashboard\Product\ProductRepositoryInterface;
use App\Repositories\Dashboard\Staff\StaffRepository;
use App\Repositories\Dashboard\Staff\StaffRepositoryInterface;
use Illuminate\Process\Pipe;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Bind the interface to the implementation
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(ProfileRepositoryInterface::class, ProfileRepository::class);
        $this->app->bind(CompanyRepositoryInterface::class, CompanyRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(PackageRepositoryInterface::class, PackageRepository::class);
        $this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepository::class);
        $this->app->bind(PackageItemRepositoryInterface::class, PackageItemRepository::class);
        $this->app->bind(CompanyPackageItemRepositoryInterface::class, CompanyPackageItemRepository::class);
        $this->app->bind(LeadRepositoryInterface::class, LeadRepository::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
        $this->app->bind(LeadAddressRepositoryInterface::class, LeadAddressRepository::class);
        $this->app->bind(InvoiceRepositoryInterface::class, InvoiceRepository::class);
        $this->app->bind(QuoteRepositoryInterface::class, QuoteRepository::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(AgreementRepositoryInterface::class, AgreementRepository::class);
        $this->app->bind(CostRepositoryInterface::class, CostRepository::class);
        $this->app->bind(PipelineRepositoryInterface::class, PipelineRepository::class);
        $this->app->bind(CalculatorRepositoryInterface::class, CalculatorRepository::class);
        $this->app->bind(StaffRepositoryInterface::class, StaffRepository::class);
        
        // admin
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);
    }

    public function boot()
    {
        //
    }
}
