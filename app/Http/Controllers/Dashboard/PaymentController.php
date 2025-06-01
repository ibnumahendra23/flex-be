<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\PaymentService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for handling payment-related endpoints for companies.
 * All payment actions are performed on the company entity (not user).
 *
 * - setupStripeIntent: Creates a Stripe SetupIntent for collecting payment method.
 * - addPaymentMethod: Attaches a new payment method to the company.
 * - handleWebhook: Handles Stripe webhook events (e.g., payment, trial, subscription updates).
 */
class PaymentController extends Controller
{
    protected $service;
    protected string $moduleName = 'payment';

    public function __construct(PaymentService $service)
    {
        $this->service = $service;
    }

    public function setupStripeIntent(): JsonResponse
    {
        $res = $this->service->setupStripeIntent();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'setup_intent')
        );
    }

    public function addPaymentMethod(Request $request): JsonResponse
    {
        $res = $this->service->addPaymentMethod($request);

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

    public function handleWebhook(Request $request): JsonResponse
    {
        $res = $this->service->handleWebhook($request);

        return response()->json(['message' => $res], 200);
    }
}
