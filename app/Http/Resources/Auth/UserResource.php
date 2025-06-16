<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\PackageItemResource;
use App\Http\Resources\Dashboard\RoleResource;
use App\Http\Resources\Dashboard\CompanyPackageItemResource;
use App\Models\User;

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
class UserResource extends BaseResource
{
    /**
     * Current resource.
     *
     * @var User
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array<string, bool|string>
     * 
     * stripe status
     * trialing //Sedang dalam masa trial.
     * active //Langganan aktif dan berbayar.
     * canceled //Telah dibatalkan.
     * incomplete //Belum selesai proses pembayaran.
     * PAST_DUE 'past_due'; //Gagal bayar, menunggu pembayaran.
     * UNPAID 'unpaid'; //Tidak aktif karena gagal bayar.
     */
    public function toArray($request): array
    {
        $mainCompany = $this->mainCompany();
        $isCompanyOwner = $this->isCompanyOwner();

        $subscription = null;
        if ($mainCompany) {
            $companySubscription = $mainCompany->subscription('default');
            $subscription = $companySubscription ? $companySubscription->stripe_status : null;
        }

        return [
            'user_id'        => $this->id,
            'name'           => $this->name,
            'email'          => $this->email,
            'language'       => $this->language,
            'has_verified_email' => $this->hasVerifiedEmail(),
            'company' =>  $isCompanyOwner ? new CompanyResource(
                $this->whenLoaded('mainCompany')
            ) : null,

            // 'has_main_company' => $this->hasMainCompany(),
            // 'has_payment_method' => $mainCompany?->hasPaymentMethod() ?? false,
            
            // 'package_items' => $mainCompany?->package_items->first(),

            // 'payment_method' => $mainCompany?->paymentMethods() ?? [],
            
            // // 'has_subscription' => $mainCompany?->hasActiveSubscription() ?? false,
            // // 'is_on_trial' => $mainCompany?->onTrial() ?? false,
            // 'trial_ends_at' => $mainCompany?->trial_ends_at,
            'status_subscription' => $subscription,
            'role' => new RoleResource(
                $this->whenLoaded('role')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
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
