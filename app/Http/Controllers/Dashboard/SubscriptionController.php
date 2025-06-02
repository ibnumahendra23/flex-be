<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\SubscriptionService;
use App\Helpers\ResponseHelper;
use App\Helpers\ModuleLangHelper;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Dashboard\SubscriptionResource;

/**
 * @OA\Tag(
 *     name="Subscription",
 *     description="Subscription management endpoints"
 * )
 */
class SubscriptionController extends Controller
{
    protected $service;
    protected string $moduleName = 'subscription';

    public function __construct(SubscriptionService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/subscription",
     *     tags={"Subscription"},
     *     summary="List all subscriptions",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Subscriptions fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array",
     *                     @OA\Items(ref="#/components/schemas/SubscriptionResource")
     *                 ),
     *                 @OA\Property(property="links", type="object"),
     *                 @OA\Property(property="meta", type="object")
     *             ),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=400),
     *             @OA\Property(property="message", type="string", example="Error message."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"Some error"})
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $res = $this->service->index($request);
        return ResponseHelper::success(
            paginate_with_resource(SubscriptionResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/subscription/{id}",
     *     tags={"Subscription"},
     *     summary="Show a subscription",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Subscription fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/SubscriptionResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Not found",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="code", type="integer", example=404),
     *             @OA\Property(property="message", type="string", example="Subscription not found."),
     *             @OA\Property(property="result", type="null", example=null),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example={"Not found"})
     *         )
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $res = $this->service->show($id);
        return ResponseHelper::success(new SubscriptionResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Schema(
     *     schema="SubscriptionResource",
     *     type="object",
     *     @OA\Property(property="id", type="integer", example=1),
     *     @OA\Property(property="type", type="string", example="default"),
     *     @OA\Property(property="stripe_id", type="string", example="sub_123"),
     *     @OA\Property(property="stripe_status", type="string", example="active"),
     *     @OA\Property(property="stripe_price", type="string", example="price_123"),
     *     @OA\Property(property="quantity", type="integer", example=1),
     *     @OA\Property(property="trial_ends_at", type="string", format="date-time", example="2024-06-01T00:00:00Z"),
     *     @OA\Property(property="ends_at", type="string", format="date-time", example="2024-12-01T00:00:00Z"),
     *     @OA\Property(property="user", ref="#/components/schemas/UserResource"),
     *     @OA\Property(property="created_at", type="string", format="date-time"),
     *     @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
}
