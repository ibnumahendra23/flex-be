<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\PackageItemResource;
use App\Http\Resources\Dashboard\RoleResource;
use App\Http\Resources\Dashboard\CompanyPackageItemResource;
use App\Models\User;
use App\Enums\RoleEnum;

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
        // $mainCompany = $this->mainCompany();
        // $isCompanyOwner = $this->isCompanyOwner();

        // $subscription = null;
        // if ($mainCompany) {
        //     $companySubscription = $mainCompany->subscription('default');
        //     $subscription = $companySubscription ? $companySubscription->stripe_status : null;
        // }

        // if ($isCompanyOwner) {
        //     return [
        //         'user_id'        => $this->id,
        //         'name'           => $this->name,
        //         'email'          => $this->email,
        //         'phone'          => $this->phone,
        //         'language'       => $this->language,
        //         'has_verified_email' => $this->hasVerifiedEmail(),
        //         'has_payment_method' => $mainCompany->hasPaymentMethod(),
        //         'payment_method' => $mainCompany->defaultPaymentMethod(),
        //         'status_subscription' => $subscription,
        //         'role' => new RoleResource(
        //             $this->whenLoaded('role')
        //         ),
        //     ];
        // } else {
        //     // Else employee, customer, or other roles
        //     return [
        //         'user_id'        => $this->id,
        //         'name'           => $this->name,
        //         'email'          => $this->email,
        //         'phone'          => $this->phone,
        //         'language'       => $this->language,
        //         'has_verified_email' => $this->hasVerifiedEmail(),
        //         'has_main_company' => $this->hasMainCompany(),
        //         'role' => new RoleResource(
        //             $this->whenLoaded('role')
        //         ),
        //     ];
        // }

        $role = $this->role->name;
        $acc = $this->getAccess();
        $hasMainCompany = $this->hasMainCompany();
        $mainCompany = $this->mainCompany();
        $verifiedEmail = $this->hasVerifiedEmail();

        return match ($role) {
            RoleEnum::Admin->value    => [
                'user_id'        => $this->id,
                'name'           => $this->name,
                'email'          => $this->email,
                'language'       => $this->language,
                'has_verified_email' => $verifiedEmail,
                'acc'            => $acc
            ],
            RoleEnum::Company->value  => match ($hasMainCompany) {
                true => [
                    'user_id'        => $this->id,
                    'name'           => $this->name,
                    'email'          => $this->email,
                    'language'       => $this->language,
                    'has_verified_email' => $verifiedEmail,
                    'has_payment_method' => $mainCompany?->hasPaymentMethod(),
                    'default_payment_method' => $mainCompany?->defaultPaymentMethod(),
                    'payment_methods' => $mainCompany?->paymentMethods(),
                    'subscription' => $mainCompany?->subscription('default'),
                    'subscription_status' => $mainCompany?->subscription('default')?->stripe_status,
                    'acc'            => $acc
                ],
                false => [
                    'user_id'        => $this->id,
                    'name'           => $this->name,
                    'email'          => $this->email,
                    'language'       => $this->language,
                    'has_verified_email' => $verifiedEmail,
                    'acc'            => $acc

                ],
            },
            RoleEnum::Employee->value => [
                'user_id'        => $this->id,
                'name'           => $this->name,
                'email'          => $this->email,
                'language'       => $this->language,
                'has_verified_email' => $verifiedEmail,
                'has_main_company' => $hasMainCompany,
                'has_payment_method' => $mainCompany?->hasPaymentMethod(),
                'acc'            => $acc
            ],
            default => [
                'user_id'        => $this->id,
                'name'           => $this->name,
                'email'          => $this->email,
                'language'       => $this->language,
                'has_verified_email' => $verifiedEmail,
                'has_main_company' => $hasMainCompany,
                'has_payment_method' => $mainCompany?->hasPaymentMethod(),
                'acc'            => $acc
            ],
        };
    }
}
