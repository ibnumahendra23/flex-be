<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\BaseResource;
use App\Models\User;
use Illuminate\Http\Request;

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
            'is_on_trial' => $this->isOnTrial(),
            'trial_ends_at' => $this->trial_ends_at,
            'subscription_ends_at' => $this->subscription_ends_at,
            'has_payment_method' => $this->hasPaymentMethod(),
            'has_active_subscription' => $this->hasActiveSubscription(),
            'has_verified_email' => $this->hasVerifiedEmail(),
        ];
    }
}
