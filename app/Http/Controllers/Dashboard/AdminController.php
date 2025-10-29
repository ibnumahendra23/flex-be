<?php

namespace App\Http\Controllers\Dashboard;

use App\Events\SupportEvent;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\AdminPackage\UpdateAdminPackageRequest;
use App\Http\Requests\Dashboard\FAQ\StoreFaqRequest;
use App\Http\Requests\Dashboard\FAQ\UpdateFaqRequest;
use App\Http\Requests\Dashboard\Partner\StorePartnerRequest;
use App\Http\Requests\Dashboard\Partner\UpdatePartnerRequest;
use App\Http\Requests\Dashboard\Support\StoreSupportRequest;
use App\Http\Requests\Dashboard\Support\UpdateSupportRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\Dashboard\Admin\FaqCategoryResource;
use App\Http\Resources\Dashboard\Admin\FaqResource;
use App\Http\Resources\Dashboard\Admin\MemberResource;
use App\Http\Resources\Dashboard\Admin\PackageFeatureResource;
use App\Http\Resources\Dashboard\Admin\PackageResource;
use App\Http\Resources\Dashboard\Admin\PartnerResource;
use App\Http\Resources\Dashboard\Admin\SubscriptionResource;
use App\Http\Resources\Dashboard\Admin\TicketMessageResource;
use App\Http\Resources\Dashboard\Admin\TicketResource;
use App\Http\Resources\Dashboard\CommunityGroupResource;
use App\Models\Company;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Partner;
use App\Models\Support;
use App\Services\Dashboard\AdminService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected $service;
    protected string $moduleName = 'admin';

    public function __construct(AdminService $adminService)
    {
        $this->service = $adminService;
    }

    // ================================== Member ==================================\\
    public function listMembers(Request $request): JsonResponse
    {
        $res = $this->service->listMembers($request);

        return ResponseHelper::success(
            paginate_with_resource(MemberResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function statusMember(Company $company_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);
        $res = $this->service->statusMember($company_id, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
    public function memberAddPeriode(Company $company_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'month' => 'required|numeric|min:1',
        ]);
        $res = $this->service->memberAddPeriode($company_id, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }



    // ================================== Subscription ==================================\\
    public function listSubscriptions(Request $request): JsonResponse
    {
        $res = $this->service->listSubscriptions($request);

        return ResponseHelper::success(
            paginate_with_resource(SubscriptionResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'subscriptions')
        );
    }

    // ================================== Package ==================================\\
    public function listPackage(Request $request): JsonResponse
    {
        $res = $this->service->listPackage($request);

        return ResponseHelper::success(
            paginate_with_resource(PackageResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }
    public function updatePackage(UpdateAdminPackageRequest $request): JsonResponse
    {
        $res = $this->service->updatePackage($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'packages')
        );
    }

    public function listPackageFeatures(Request $request): JsonResponse
    {
        $res = $this->service->listPackageFeatures($request);

        return ResponseHelper::success(
            paginate_with_resource(PackageFeatureResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'package_features')
        );
    }

    public function listPackageFeaturesCategory(): JsonResponse
    {
        $res = $this->service->listPackageFeaturesCategory();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'package_features_category')
        );
    }
    public function updateFeatureStatus(Request $request): JsonResponse
    {
        $request = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'feature_id' => 'required|exists:features,id',
            'active' => 'required|boolean',
        ]);

        $res = $this->service->updateFeatureStatus($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'package_features_category')
        );
    }

    // ================================== FAQ ==================================\\
    public function listFaqCategory(Request $request): JsonResponse
    {
        $res = $this->service->listFaqCategory($request);

        return ResponseHelper::success(
            paginate_with_resource(FaqCategoryResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'faq')
        );
    }
    public function storeFaqCategory(Request $request): JsonResponse
    {
        $request = $request->validate([
            'name' => 'required|string',
        ]);

        $res = $this->service->storeFaqCategory($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'faq')
        );
    }
    public function updateFaqCategory(FaqCategory $data, Request $request): JsonResponse
    {
        $request = $request->validate([
            'name' => 'required|string',
        ]);

        $res = $this->service->updateFaqCategory($data, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'faq')
        );
    }
    public function destroyFaqCategory(DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyFaqCategory($ids, $force);

        return ResponseHelper::success(
            FaqCategoryResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listFaq(Request $request): JsonResponse
    {
        $this->authorize('view', Faq::class);
        $res = $this->service->listFaq($request);

        return ResponseHelper::success(
            paginate_with_resource(FaqResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'faq_category')
        );
    }
    public function showFaq(Faq $data): JsonResponse
    {
        $this->authorize('view', Faq::class);
        $res = $this->service->showFaq($data);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'faq')
        );
    }
    public function storeFaq(StoreFaqRequest $request): JsonResponse
    {
        $this->authorize('create', Faq::class);
        $res = $this->service->storeFaq($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'faq_category')
        );
    }
    public function updateFaq(Faq $data, UpdateFaqRequest $request): JsonResponse
    {
        $this->authorize('update', Faq::class);
        $res = $this->service->updateFaq($data, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'faq_category')
        );
    }
    public function destroyFaq(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Faq::class);
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyFaq($ids, $force);

        return ResponseHelper::success(
            FaqResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    // ================================== Overview ==================================\\
    public function overviewMember(): JsonResponse
    {
        $res = $this->service->overviewMember();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'overview_member')
        );
    }
    public function overviewProfit(Request $request): JsonResponse
    {
        $res = $this->service->overviewProfit($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'overview_profit')
        );
    }

    // ================================== Partners ==================================\\
    public function listPartners(Request $request): JsonResponse
    {
        $res = $this->service->listPartners($request);

        return ResponseHelper::success(
            paginate_with_resource(PartnerResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function showPartners(Partner $data): JsonResponse
    {
        $res = $this->service->showPartners($data);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function storePartners(StorePartnerRequest $request): JsonResponse
    {
        $res = $this->service->storePartners($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function updatePartners(Partner $data, UpdatePartnerRequest $request): JsonResponse
    {
        $res = $this->service->updatePartners($data, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function destroyPartners(DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyPartners($ids, $force);

        return ResponseHelper::success(
            FaqResource::collection($res),
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    // ================================== Supports ==================================\\
    public function listTicket(Request $request): JsonResponse
    {
        $this->authorize('view', Support::class);
        $res = $this->service->listTicket($request);

        return ResponseHelper::success(
            paginate_with_resource(TicketResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'tickets')
        );
    }

    public function showTicket(Support $support_id): JsonResponse
    {
        $this->authorize('view', Support::class);
        $res = $this->service->showTicket($support_id);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'tickets')
        );
    }
    public function storeTicket(StoreSupportRequest $request): JsonResponse
    {
        $this->authorize('create', Support::class);
        $res = $this->service->storeTicket($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function updateTicket(Support $support_id, UpdateSupportRequest $request): JsonResponse
    {
        $this->authorize('update', Support::class);
        $res = $this->service->updateTicket($support_id, $request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'partners')
        );
    }
    public function getMessage(Support $support_id, Request $request): JsonResponse
    {
        $res = $this->service->getMessage($support_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(TicketMessageResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'ticket_message')
        );
    }
    public function storeMessage(Support $support_id, Request $request): JsonResponse
    {
        $request = $request->validate([
            'message' => 'required|string|max:1000',
        ]);
        $res = $this->service->storeMessage($support_id, $request);

        broadcast(new SupportEvent($res))->toOthers();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'ticket_message')
        );
    }

    // ================================== Community ==================================\\
    public function listGroup(Request $request): JsonResponse
    {
        $res = $this->service->listGroup($request);

        return ResponseHelper::success(
            paginate_with_resource(CommunityGroupResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'groups')
        );
    }
    // public function listPostsCommunity(Request $request): JsonResponse
    // {
    //     $res = $this->service->listPostsCommunity($request);

    //     return ResponseHelper::success(
    //         paginate_with_resource(CommunityPostResource::class, $res),
    //         ModuleLangHelper::get($this->moduleName, 'groups')
    //     );
    // }
}
