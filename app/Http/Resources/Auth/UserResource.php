<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\PackageItemResource;
use App\Http\Resources\Dashboard\RoleResource;
use App\Http\Resources\Dashboard\CompanyPackageItemResource;
use App\Models\User;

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
     */
    public function toArray($request): array
    {
        $mainCompany = $this->mainCompany();

        return [
            'user_id'        => $this->id,
            'name'           => $this->name,
            'email'          => $this->email,
            'language'       => $this->language,

            'has_verified_email' => $this->hasVerifiedEmail(),
            'has_payment_method' => $mainCompany?->hasPaymentMethod() ?? false,
            'payment_method' => $mainCompany?->paymentMethods() ?? [],
            'has_main_company' => $this->hasMainCompany(),

            // 'has_subscription' => $mainCompany?->hasActiveSubscription() ?? false,
            'is_on_trial' => $mainCompany?->onTrial() ?? false,
            'trial_ends_at' => $mainCompany?->trial_ends_at,

            // 'has_subscription' => $mainCompany?->subscribed('default') ?? false,
            // 'subscription' => $mainCompany?->whenLoaded('packageItems'),
            // 'subscription_ends_at' => $mainCompany?->subscription('default')?->ends_at,
            // 'packages' => $mainCompany?->package(),

            // 'has_company' => $this->hasCompany(),
            'company' =>  $this->whenLoaded('company'),

            'role' => new RoleResource(
                $this->whenLoaded('role')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
