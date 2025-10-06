<?php

namespace App\Http\Controllers\Dashboard;

use App\Services\Dashboard\ProfileService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Profile\UpdateProfileRequest;
use App\Http\Requests\Dashboard\Profile\VerifyEmailProfileRequest;
use App\Http\Resources\Auth\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Profile",
 *     description="User profile endpoints"
 * )
 */
class ProfileController extends Controller
{
    protected $service;
    protected string $moduleName = 'profile';

    public function __construct(ProfileService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Get(
     *     path="/api/profile",
     *     tags={"Profile"},
     *     summary="Show user profile",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Profile fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/UserResource"),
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
     *             @OA\Property(property="message", type="string", example="Profile not found."),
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
    public function show(): JsonResponse
    {
        // $this->authorize('read', User::class);
        $res = $this->service->show();

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'show')
        );
    }

    /**
     * @OA\Put(
     *     path="/api/profile",
     *     tags={"Profile"},
     *     summary="Update user profile",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateProfileRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Profile updated successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/UserResource"),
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
     *             }, example={"email": "The email field is required."})
     *         )
     *     )
     * )
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        // $this->authorize('update', User::class);
        $res = $this->service->update($request->validated());

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'update')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/profile/request-email",
     *     tags={"Profile"},
     *     summary="Request email verification",
     *     @OA\Response(
     *         response=200,
     *         description="Requested",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Verification email sent."),
     *             @OA\Property(property="result", type="string", example="Verification email sent."),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function requestEmail(): JsonResponse
    {
        $res = $this->service->requestEmail();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'request_email_verification')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/profile/verify-email",
     *     tags={"Profile"},
     *     summary="Verify email",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/VerifyEmailProfileRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Verified",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Email verified."),
     *             @OA\Property(property="result", type="string", example="Email verified."),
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
     *             }, example={"token": "The token field is required."})
     *         )
     *     )
     * )
     */
    public function verifyEmail(VerifyEmailProfileRequest $request): JsonResponse
    {
        $res = $this->service->verifyEmail($request->validated());

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'verify_email_verification')
        );
    }

    /**
     * @OA\Delete(
     *     path="/api/profile",
     *     tags={"Profile"},
     *     summary="Delete user profile",
     *     @OA\Response(response=200, description="Deleted")
     * )
     */
    public function destroy(): JsonResponse
    {
        $res = $this->service->destroy();

        return ResponseHelper::success(
            new UserResource($res),
            ModuleLangHelper::get($this->moduleName, 'destroy')
        );
    }

    /**
     * @OA\Schema(
     *     schema="UserResource",
     *     type="object",
     *     @OA\Property(property="user_id", type="integer", example=1),
     *     @OA\Property(property="name", type="string", example="John Doe"),
     *     @OA\Property(property="email", type="string", example="john@example.com"),
     *     @OA\Property(property="language", type="string", example="en"),
     *     @OA\Property(property="has_verified_email", type="boolean", example=true),
     *     @OA\Property(property="has_main_company", type="boolean", example=true),
     *     @OA\Property(property="has_payment_method", type="boolean", example=true),
     *     @OA\Property(property="payment_method", type="array", @OA\Items(type="object")),
     *     @OA\Property(property="trial_ends_at", type="string", format="date-time", example="2024-06-01T00:00:00Z"),
     *     @OA\Property(property="company", type="object"),
     *     @OA\Property(property="role", type="object"),
     *     @OA\Property(property="created_at", type="string", format="date-time"),
     *     @OA\Property(property="updated_at", type="string", format="date-time")
     * )
     */
}
