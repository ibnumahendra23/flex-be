<?php

namespace App\Repositories\Dashboard\Admin;

use App\Models\Company;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\FeaturePackage;
use App\Models\Package;
use App\Models\Partner;
use App\Models\Support;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AdminRepositoryInterface
{
    public function listMembers(Request $request): LengthAwarePaginator;
    public function statusMember(Company $company, array $request): Company;
    public function memberAddPeriode(Company $company, array $request): Collection;

    public function listSubscriptions(Request $request): LengthAwarePaginator;

    public function listPackage(Request $request): LengthAwarePaginator;
    public function updatePackage($request): Package;
    public function listPackageFeatures(Request $request): LengthAwarePaginator;
    public function listPackageFeaturesCategory(): array;
    public function updateFeatureStatus(Request $request): FeaturePackage;

    public function listFaqCategory(Request $request): LengthAwarePaginator;
    public function storeFaqCategory(Request $request): FaqCategory;
    public function updateFaqCategory(FaqCategory $data, $request): FaqCategory;
    public function getFaqCategoryByIds(array $ids): Collection;
    public function destroyFaqCategory(FaqCategory $categories, bool $force = false): FaqCategory;

    public function listFaq(Request $request): LengthAwarePaginator;
    public function storeFaq(Request $request): Faq;
    public function showFaq(Faq $data): Faq;
    public function updateFaq(Faq $data, Request $request): Faq;
    public function getFaqByIds(array $ids): Collection;
    public function destroyFaq(Faq $categories, bool $force = false): Faq;

    public function overviewMember(): array;
    public function overviewProfit(Request $request): array;

    public function listPartners(Request $request): LengthAwarePaginator;
    public function storePartners(Request $request): Partner;
    public function updatePartners(Partner $partner, Request $request): Partner;
    public function getPartnerByIds(array $ids): Collection;
    public function destroyPartners(Partner $partner, bool $force = false): Partner;
    public function showPartners(Partner $data): Partner;

    public function listTicket(Request $request): LengthAwarePaginator;
    public function showTicket(Support $support): Support;
    public function storeTicket(Request $request): Support;
    public function getMessage(Support $support, Request $request): LengthAwarePaginator;
    public function storeMessage(Support $support, array $request): Support;
    public function updateTicket(Support $support, $request): Support;

    public function listGroup(Request $request): LengthAwarePaginator;
}
