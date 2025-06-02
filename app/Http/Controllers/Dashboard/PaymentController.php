<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\PaymentService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Payment\UpdatePaymentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Payment",
 *     description="Payment endpoints"
 * )
 */
class PaymentController extends Controller
{
    protected $service;
    protected string $moduleName = 'payment';

    public function __construct(PaymentService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Post(
     *     path="/api/payment/intent",
     *     tags={"Payment"},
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
    public function setupStripeIntent(): JsonResponse
    {
        $res = $this->service->setupStripeIntent();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'setup_intent')
        );
    }

    /**
     * @OA\Put(
     *     path="/api/payment",
     *     tags={"Payment"},
     *     summary="Add or update payment method",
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
    public function addPaymentMethod(UpdatePaymentRequest $request): JsonResponse
    {
        $res = $this->service->addPaymentMethod($request->validated());

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'add_credit_card')
        );
    }


    // public function subscribe(Request $request): JsonResponse
    // {
    //     $res = $this->service->subscribe($request);

    //     return ResponseHelper::success(
    //         $res,
    //         ModuleLangHelper::get($this->moduleName, 'subscribe')
    //     );
    // }

    /**
     * @OA\Post(
     *     path="/api/payment/webhook",
     *     tags={"Payment"},
     *     summary="Handle Stripe webhook events",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(type="object")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Webhook handled",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="message", type="string", example="Webhook handled.")
     *         )
     *     )
     * )
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        $res = $this->service->handleWebhook($request);

        return response()->json(['message' => $res], 200);
    }
}
