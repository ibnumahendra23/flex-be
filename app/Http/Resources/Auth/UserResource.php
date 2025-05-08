<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use App\Http\Resources\Dashboard\CompanyResource;
use App\Http\Resources\Dashboard\PackageItemResource;
use App\Http\Resources\Dashboard\RoleResource;
use App\Http\Resources\Dashboard\UserPackageItemResource;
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
        return [
            'user_id'        => $this->id,
            'name'           => $this->name,
            'email'          => $this->email,
            'language'       => $this->language,
            'is_on_trial' => $this->onTrial(),
            'trial_ends_at' => $this->trialEndsAt(),
            'subscription_ends_at' => $this->subscription_ends_at,
            'has_payment_method' => $this->hasPaymentMethod(),
            'payment_method' => $this->paymentMethods(),
            'has_active_subscription' => $this->hasActiveSubscription(),
            'has_verified_email' => $this->hasVerifiedEmail(),
            'has_company' => $this->hasMainCompany(),
            'has_subscription' => $this->hasActiveSubscription('default'),
            'company' => $this->when(
                $this->hasCompanies(),
                fn() => new CompanyResource(optional($this->whenLoaded('mainCompany'))->company)
            ),
            'role' => new RoleResource(
                $this->whenLoaded('role')
            ),
            'subscription' => [
                'selected_package_item' => $this->whenLoaded('userPackageItem'),
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
