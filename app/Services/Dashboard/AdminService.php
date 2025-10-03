<?php

namespace App\Services\Dashboard;

use App\Models\Company;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FeaturePackage;
use App\Models\Package;
use App\Models\Partner;
use App\Models\Subscription;
use App\Models\Support;
use App\Repositories\Dashboard\Admin\AdminRepositoryInterface;
use App\Services\StripeService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class AdminService
{

    public function __construct(
        protected AdminRepositoryInterface $repository,
        protected StripeService $stripeService
    ) {}

    // ================================== Member ==================================\\
    public function listMembers($request): LengthAwarePaginator
    {
        return $this->repository->listMembers($request);
    }
    public function statusMember(Company $company_id, array $request): Company
    {
        return $this->repository->statusMember($company_id, $request);
    }

    public function memberAddPeriode(Company $company_id, array $request): Subscription
    {
        $this->repository->memberAddPeriode($company_id, $request);
        return $this->stripeService->addPeriodSubscription($company_id);
    }


    // ================================== Subscription ==================================\\
    public function listSubscriptions($request): LengthAwarePaginator
    {
        return $this->repository->listSubscriptions($request);
    }

    // ================================== Package ==================================\\
    public function listPackage($request): LengthAwarePaginator
    {
        return $this->repository->listPackage($request);
    }
    public function updatePackage($request): Package
    {
        return $this->repository->updatePackage($request);
    }
    public function listPackageFeatures($request): LengthAwarePaginator
    {
        return $this->repository->listPackageFeatures($request);
    }

    public function listPackageFeaturesCategory(): array
    {
        return $this->repository->listPackageFeaturesCategory();
    }

    public function updateFeatureStatus($request): FeaturePackage
    {
        return $this->repository->updateFeatureStatus($request);
    }

    // ================================== FAQ ==================================\\
    public function listFaqCategory($request): LengthAwarePaginator
    {
        return $this->repository->listFaqCategory($request);
    }
    public function storeFaqCategory($request): FaqCategory
    {
        return $this->repository->storeFaqCategory($request);
    }
    public function updateFaqCategory(FaqCategory $data, $request): FaqCategory
    {
        return $this->repository->updateFaqCategory($data, $request);
    }
    public function destroyFaqCategory(array $ids, bool $force = false): Collection
    {
        $categories = $this->repository->getFaqCategoryByIds($ids);
        foreach ($categories as $lead) {
            $this->repository->destroyFaqCategory($lead, $force);
        }

        return $categories;
    }

    public function listFaq($request): LengthAwarePaginator
    {
        return $this->repository->listFaq($request);
    }
    public function showFaq(Faq $data): Faq
    {
        return $this->repository->showFaq($data);
    }
    public function storeFaq(Request $request): Faq
    {
        return $this->repository->storeFaq($request);
    }
    public function updateFaq(Faq $data, Request $request): Faq
    {
        return $this->repository->updateFaq($data, $request);
    }
    public function destroyFaq(array $ids, bool $force = false): Collection
    {
        $categories = $this->repository->getFaqByIds($ids);
        foreach ($categories as $lead) {
            $this->repository->destroyFaq($lead, $force);
        }

        return $categories;
    }

    // ================================== Overview ==================================\\
    public function overviewMember(): array
    {
        return $this->repository->overviewMember();
    }
    public function overviewProfit(Request $request): array
    {
        return $this->repository->overviewProfit($request);
    }

    // ================================== Partners ==================================\\
    public function listPartners($request): LengthAwarePaginator
    {
        return $this->repository->listPartners($request);
    }
    public function showPartners(Partner $data): Partner
    {
        return $this->repository->showPartners($data);
    }
    public function storePartners(Request $request): Partner
    {
        return $this->repository->storePartners($request);
    }
    public function updatePartners(Partner $data, Request $request): Partner
    {
        return $this->repository->updatePartners($data, $request);
    }
    public function destroyPartners(array $ids, bool $force = false): Collection
    {
        $categories = $this->repository->getPartnerByIds($ids);
        foreach ($categories as $lead) {
            $this->repository->destroyPartners($lead, $force);
        }

        return $categories;
    }

    // ================================== Support ==================================\\
    public function listTicket($request): LengthAwarePaginator
    {
        return $this->repository->listTicket($request);
    }

    public function showTicket(Support $support): Support
    {
        return $this->repository->showTicket($support);
    }
    public function storeTicket(Request $request): Support
    {
        return $this->repository->storeTicket($request);
    }
    public function updateTicket(Support $support, Request $request): Support
    {
        return $this->repository->updateTicket($support, $request);
    }
    public function getMessage(Support $support, Request $request): LengthAwarePaginator
    {
        return $this->repository->getMessage($support, $request);
    }
    public function storeMessage(Support $support, $request): Support
    {
        return $this->repository->storeMessage($support, $request);
    }

    // ================================== Community ==================================\\
    public function listGroup($request): LengthAwarePaginator
    {
        return $this->repository->listGroup($request);
    }
}
