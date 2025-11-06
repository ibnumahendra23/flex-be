<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\WebhookTypeEnum;
use App\Services\Dashboard\SettingService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Attachment\DestroyAttachmentRequest;
use App\Http\Requests\Dashboard\Attachment\StoreAttachmentRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Requests\Dashboard\Company\CancelEmployee;
use App\Http\Requests\Dashboard\Company\CompanyAgenda\StoreCompanyAgendaRequest;
use App\Http\Requests\Dashboard\Company\CompanyAgenda\UpdateAgendaColorRequest;
use App\Http\Requests\Dashboard\Company\CompanyTeam\StoreCompanyTeamRequest;
use App\Http\Requests\Dashboard\Company\CompanyTeam\StoreCompanyTeamUserRequest;
use App\Http\Requests\Dashboard\Company\CompanyTeam\UpdateCompanyTeamRequest;
use App\Http\Requests\Dashboard\Company\StoreCompanyRequest;
use App\Http\Requests\Dashboard\Company\UpdateCompanyRequest;
use App\Http\Requests\Dashboard\Company\InviteEmployee;
use App\Http\Requests\Dashboard\Company\ResendEmployee;
use App\Http\Requests\Dashboard\Company\UpdateEmployeeStatusRequest;
use App\Http\Requests\Dashboard\Company\WorkAgreement\UpdateWorkAgreementRequest;
use App\Http\Requests\Dashboard\Package\UpdatePackageRequest;
use App\Http\Requests\UpdateMailTemplatesRequest;
use App\Http\Requests\UpdateSignatureRequest;
use App\Http\Resources\CompanyWebhookResource;
use App\Http\Resources\Dashboard\CompanyAgendaResource;
use App\Http\Resources\Dashboard\CompanyInvitationResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\CompanyTeamResource;
use App\Http\Resources\Dashboard\CompanyUserResource;
use App\Http\Resources\Dashboard\PermissionResource;
use App\Http\Resources\WorkAgreementResource;
use App\Models\Agreement;
use App\Models\Appointment;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyAgendaColor;
use App\Models\CompanyInvitation;
use App\Models\CompanyReputation;
use App\Models\CompanySignature;
use App\Models\CompanyTeam;
use App\Models\CompanyUser;
use App\Models\CompanyUserRole;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\User;
use App\Models\Webhook;
use App\Models\WorkAgreement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @OA\Tag(
 *     name="Setting",
 *     description="Company and subscription settings endpoints"
 * )
 */
class SettingController extends Controller
{
    protected $service;
    protected string $moduleName = 'profile';

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Put(
     *     path="/api/setting/package",
     *     tags={"Setting"},
     *     summary="Update company subscription package",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdatePackageRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Package updated."),
     *             @OA\Property(property="result", type="object"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=422),
     *             @OA\Property(property="message", type="string", example="Validation error."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"package_id": "The package_id field is required."})
     *         )
     *     )
     * )
     */
    public function updatePackage(UpdatePackageRequest $request): JsonResponse
    {
        $res = $this->service->updatePackage($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_package'));
    }

    /**
     * @OA\Put(
     *     path="/api/setting/payment",
     *     tags={"Setting"},
     *     summary="Update company payment method",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdatePaymentRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Payment method updated."),
     *             @OA\Property(property="result", type="object"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=422),
     *             @OA\Property(property="message", type="string", example="Validation error."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"payment_method_id": "The payment_method_id field is required."})
     *         )
     *     )
     * )
     */
    public function updatePayment(Request $request): JsonResponse
    {
        $res = $this->service->updatePayment($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_payment'));
    }

    /**
     * @OA\Post(
     *     path="/api/setting/intent",
     *     tags={"Setting"},
     *     summary="Create Stripe SetupIntent",
     *     @OA\Response(
     *         response=200,
     *         description="Created",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="SetupIntent created."),
     *             @OA\Property(property="result", type="object"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function createIntent(Request $request): JsonResponse
    {
        $res = $this->service->createIntent($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'create_intent'));
    }


    public function createCustomerSession(Request $request): JsonResponse
    {
        $res = $this->service->createCustomerSession($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'create_customer_session'));
    }

    /**
     * @OA\Post(
     *     path="/api/setting/trial",
     *     tags={"Setting"},
     *     summary="Activate free trial",
     *     @OA\Response(
     *         response=200,
     *         description="Activated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Trial activated."),
     *             @OA\Property(property="result", type="object"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function createTrial(): JsonResponse
    {
        $res = $this->service->createTrial();
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'create_trial'));
    }

    /**
     * @OA\Post(
     *     path="/api/setting/company",
     *     tags={"Setting"},
     *     summary="Setup company",
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(response=200, description="Created")
     * )
     */
    public function setupCompany(StoreCompanyRequest $request): JsonResponse
    {
        $res = $this->service->setupCompany($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'create_company'));
    }

    /**
     * @OA\Get(
     *     path="/api/setting/company",
     *     tags={"Setting"},
     *     summary="Show company info",
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function showCompany(): JsonResponse
    {
        $this->authorize('view', Company::class);
        $res = $this->service->showCompany();
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'show_company'));
    }

    /**
     * @OA\Put(
     *     path="/api/setting/company",
     *     tags={"Setting"},
     *     summary="Update company info",
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(response=200, description="Updated")
     * )
     */
    public function updateCompany(UpdateCompanyRequest $request): JsonResponse
    {
        $this->authorize('update', Company::class);
        $res = $this->service->updateCompany($request->validated());
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'update_company'));
    }

    /**
     * @OA\Delete(
     *     path="/api/setting/company",
     *     tags={"Setting"},
     *     summary="Delete company",
     *     @OA\Response(response=200, description="Deleted")
     * )
     */
    public function destroyCompany(): JsonResponse
    {
        $res = $this->service->destroyCompany();
        return ResponseHelper::success(new CompanyResource($res), ModuleLangHelper::get($this->moduleName, 'destroy_company'));
    }


    /**
     * @OA\Get(
     *     path="/api/setting/team",
     *     tags={"Setting"},
     *     summary="List company teams",
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function indexTeam(Request $request): JsonResponse
    {
        // $this->authorize('view', CompanyTeam::class);
        $res = $this->service->indexTeam($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyTeamResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_team')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/setting/team",
     *     tags={"Setting"},
     *     summary="Create company team",
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(response=200, description="Created")
     * )
     */
    public function storeTeam(StoreCompanyTeamRequest $request): JsonResponse
    {
        $this->authorize('create', CompanyTeam::class);
        $res = $this->service->storeTeam($request->validated());
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'create_team'));
    }

    /**
     * @OA\Get(
     *     path="/api/setting/team/{id}",
     *     tags={"Setting"},
     *     summary="Show company team",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function showTeam(CompanyTeam $data): JsonResponse
    {
        $this->authorize('view', CompanyTeam::class);
        $res = $this->service->showTeam($data);
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'show_team'));
    }

    /**
     * @OA\Put(
     *     path="/api/setting/team/{id}",
     *     tags={"Setting"},
     *     summary="Update company team",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(required=true, @OA\MediaType(mediaType="application/json")),
     *     @OA\Response(response=200, description="Updated")
     * )
     */
    public function updateTeam(UpdateCompanyTeamRequest $request, CompanyTeam $data): JsonResponse
    {
        $this->authorize('update', CompanyTeam::class);
        $res = $this->service->updateTeam($data, $request->validated());
        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'update_team'));
    }

    public function destroyTeam(CompanyTeam $data): JsonResponse
    {
        $this->authorize('delete', CompanyTeam::class);
        $res = $this->service->destroyTeam($data);

        return ResponseHelper::success(new CompanyTeamResource($res), ModuleLangHelper::get($this->moduleName, 'destroy_team'));
    }

    public function inviteEmployee(InviteEmployee $request): JsonResponse
    {
        $res = $this->service->inviteEmployee($request->validated());
        return ResponseHelper::success(
            new CompanyInvitationResource($res),
            ModuleLangHelper::get($this->moduleName, 'invite_employee')
        );
    }


    // ----- Employee Invitation ----- \\
    public function listEmployeeInvitation(Request $request): JsonResponse
    {
        $this->authorize('view', CompanyInvitation::class);
        $res = $this->service->listEmployeeInvitation($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyInvitationResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list_invitation_employee')
        );
    }

    public function resendEmployeeInvitation(CompanyInvitation $data): JsonResponse
    {
        $this->authorize('create', CompanyInvitation::class);
        $res = $this->service->resendEmployeeInvitation($data);
        return ResponseHelper::success(new CompanyInvitationResource($res), ModuleLangHelper::get($this->moduleName, 'resend_employee'));
    }

    public function cancelEmployeeInvitation(CompanyInvitation $data): JsonResponse
    {
        $res = $this->service->cancelEmployeeInvitation($data);
        return ResponseHelper::success(new CompanyInvitationResource($res), ModuleLangHelper::get($this->moduleName, 'cancel_employee'));
    }


    // ----- Employee ----- \\
    public function listEmployee(Request $request): JsonResponse
    {
        $this->authorize('view', CompanyUser::class);
        $res = $this->service->listEmployee($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyUserResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list_employee')
        );
    }

    public function showEmployee(CompanyUser $data): JsonResponse
    {
        $this->authorize('view', CompanyUser::class);
        $res = $this->service->showEmployee($data);
        return ResponseHelper::success(new CompanyUserResource($res), ModuleLangHelper::get($this->moduleName, 'show_employee'));
    }

    public function updateEmployee(UpdateEmployeeStatusRequest $request, CompanyUser $data): JsonResponse
    {
        $this->authorize('update', CompanyUser::class);
        $res = $this->service->updateEmployee($data, $request->validated());
        return ResponseHelper::success(new CompanyUserResource($res), ModuleLangHelper::get($this->moduleName, 'update_employee'));
    }
    public function destroyEmployee(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', CompanyUser::class);
        $res = $this->service->destroyEmployee($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'delete_employee')
        );
    }

    // /**
    //  * exist email on company
    //  */
    // public function existEmail(ExistEmailRequest $request): bool
    // {
    //     return (bool)$this->service->existEmail($request->validated());
    // }

    public function listWorkDayEmployee(Request $request): JsonResponse
    {
        $res = $this->service->listWorkDayEmployee($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_work_days_employee')
        );
    }


    public function listCompanyRolePermissions(): JsonResponse
    {
        $res = $this->service->listCompanyRolePermissions();
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_role_company_permissions')
        );
    }
    public function listUserRolePermissions(): JsonResponse
    {
        $res = $this->service->listUserRolePermissions();
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_user_role_permissions')
        );
    }

    public function listRoleEmployee(Request $request): JsonResponse
    {
        $this->authorize('view', CompanyUserRole::class);
        $res = $this->service->listRoleEmployee($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_role_employee')
        );
    }
    public function storeRoleEmployee(Request $request): JsonResponse
    {
        $this->authorize('create', CompanyUserRole::class);
        $request = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);
        $res = $this->service->storeRoleEmployee($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_role_employee'));
    }
    public function updateRoleEmployee(CompanyUserRole $data, Request $request): JsonResponse
    {
        $this->authorize('update', CompanyUserRole::class);
        $request = $request->validate([
            'name' => 'nullable',
            'description' => 'nullable',
        ]);
        $res = $this->service->updateRoleEmployee($data, $request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_role_employee'));
    }
    public function destroyRoleEmployee(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', CompanyUserRole::class);
        $res = $this->service->destroyRoleEmployee($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'delete_role_employee')
        );
    }

    public function listRolePermission(Request $request): JsonResponse
    {
        $res = $this->service->listRolePermission($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_role_permission')
        );
    }
    public function updateRolePermission(Request $request): JsonResponse
    {
        $request = $request->validate([
            'role_id' => 'required',
            'permission_id' => 'required',
        ]);
        $res = $this->service->updateRolePermission($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_role_permission'));
    }

    public function addTeamEmployee(StoreCompanyTeamUserRequest $request): JsonResponse
    {
        $res = $this->service->addTeamEmployee($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'add_team_employee')
        );
    }

    public function removeTeamEmployee(CompanyTeam $data, DeleteMultipleRequest $request): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->removeTeamEmployee($data, $ids, $force);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'delete_employee_user')
        );
    }

    public function listCompanyAgenda(Request $request): JsonResponse
    {
        // $this->authorize('view', CompanyAgenda::class);
        $res = $this->service->listCompanyAgenda($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyAgendaResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list_company_agenda')
        );
    }

    public function createCompanyAgenda(StoreCompanyAgendaRequest $request): JsonResponse
    {
        $this->authorize('create', CompanyAgenda::class);
        $res = $this->service->storeCompanyAgenda($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'create_company_agenda')
        );
    }

    public function listCompanyAgendaColor(Request $request): JsonResponse
    {
        $this->authorize('view', CompanyAgenda::class);
        $res = $this->service->listCompanyAgendaColor($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_company_agenda_color')
        );
    }

    public function updateCompanyAgendaColor(UpdateAgendaColorRequest $request): JsonResponse
    {
        $this->authorize('update', CompanyAgenda::class);
        $res = $this->service->updateCompanyAgendaColor($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'update_company_agenda_color')
        );
    }

    public function showCompanyWorkAgreements(): JsonResponse
    {
        $this->authorize('view', WorkAgreement::class);
        $res = $this->service->showCompanyWorkAgreements();
        return ResponseHelper::success(
            new WorkAgreementResource($res),
            ModuleLangHelper::get($this->moduleName, 'show_company_work_agreements')
        );
    }

    public function updateCompanyWorkAgreements(UpdateWorkAgreementRequest $request): JsonResponse
    {
        $this->authorize('update', WorkAgreement::class);
        $res = $this->service->updateCompanyWorkAgreements($request->validated());
        return ResponseHelper::success(
            new WorkAgreementResource($res),
            ModuleLangHelper::get($this->moduleName, 'update_company_work_agreements')
        );
    }

    public function listAttachments(Request $request): JsonResponse
    {
        $this->authorize('view', [Agreement::class, Invoice::class, Quote::class]);
        $res = $this->service->listAttachments($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_company_attachments_agreements')
        );
    }

    public function storeAttachments(StoreAttachmentRequest $request): JsonResponse
    {
        $res = $this->service->storeAttachments($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store_company_attachments_agreements')
        );
    }

    public function destroyAttachments(DestroyAttachmentRequest $request): JsonResponse
    {
        // $this->authorize('destroy', Agreement::class);
        $res = $this->service->destroyAttachments($request->validated());

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function listMailTemplates(Request $request): JsonResponse
    {
        $this->authorize('view', [Agreement::class, Invoice::class, Quote::class, Appointment::class]);
        $res = $this->service->listMailTemplates($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_company_mail_templates')
        );
    }
    public function updateMailTemplates(UpdateMailTemplatesRequest $request): JsonResponse
    {
        $res = $this->service->updateMailTemplates($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store_company_mail_templates')
        );
    }

    public function listSignature(Request $request): JsonResponse
    {
        $this->authorize('view', CompanySignature::class);
        $res = $this->service->listSignature($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_company_signature')
        );
    }
    public function updateSignature(UpdateSignatureRequest $request): JsonResponse
    {
        $this->authorize('update', CompanySignature::class);
        $res = $this->service->updateSignature($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store_company_signature')
        );
    }

    public function listReputation(): JsonResponse
    {
        $this->authorize('view', CompanyReputation::class);
        $res = $this->service->listReputation();
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_company_reputation')
        );
    }
    public function updateReputation(Request $request): JsonResponse
    {
        $this->authorize('update', CompanyReputation::class);
        $request = $request->validate([
            'auto_sent_review' => ['required', 'boolean'],
            'delay' => ['required', 'numeric'],
            'min_display_rating' => ['required', 'numeric'],
            'mail_template' => ['required', 'string'],
        ]);
        $res = $this->service->updateReputation($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store_company_mail_templates')
        );
    }

    public function listPermissions(): JsonResponse
    {
        $res = $this->service->listPermissions();
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'list_permissions')
        );
    }

    public function listWebhook(Request $request): JsonResponse
    {
        $res = $this->service->listWebhook($request);
        return ResponseHelper::success(
            paginate_with_resource(CompanyWebhookResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'list_webhook')
        );
    }
    public function updateWebhook(Webhook $webhook, Request $request): JsonResponse
    {
        $request = $request->validate([
            'name' => ['nullable', 'string'],
            'platform_type' => ['nullable', Rule::in(WebhookTypeEnum::values())],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'url' => 'nullable|url',
            'description' => 'nullable|string',
        ]);
        $res = $this->service->updateWebhook($webhook, $request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'update_webhook')
        );
    }

    public function destroyWebhook(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Webhook::class);
        $res = $this->service->destroyWebhook($request->validated());
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'delete_webhook')
        );
    }

    public function storeWebhook(Request $request): JsonResponse
    {
        $request = $request->validate([
            'name' => ['required', 'string'],
            'platform_type' => ['required', Rule::in(WebhookTypeEnum::values())],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'url' => 'required|url',
            'description' => 'nullable|string',
        ]);
        $res = $this->service->storeWebhook($request);
        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'store_webhook')
        );
    }
}
