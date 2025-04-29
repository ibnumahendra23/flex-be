<?php

namespace App\Models;


use Laravel\Sanctum\HasApiTokens;
use App\Models\Dashboard\Role;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Cashier\Billable;

class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasUuids, SoftDeletes, Billable;

    /**
     * The attributes that should be cast to native types.
     * 
     * @var array<string, string>
     */
    protected $guarded = ['id'];

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';


    public $incrementing = false;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'language',
        'password',
        'language',
        'email_verified_at',
        'email_verification_code',
        'email_verification_code_expires_at',
        'global_role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_verification_code_expires_at' => 'datetime',
        ];
    }


    /**
     * Interact with the user's email_verified.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function emailVerified(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->email_verified_at !== null,
        );
    }

    /**
     * Interact with the user's email.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, string>
     */
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn($value) => strtolower(strval($value)),
        );
    }

    // ======================================================================
    // METHODS
    // ======================================================================

    /**
     * Get the user's preferred locale.
     *
     * @return string
     */
    public function preferredLocale(): string
    {
        return $this->language;
    }

    /**
     * Get the user's role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Check if the user has a specific role.
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role?->name === $role;
    }

    /**
     * Get the user's avatar URL.
     *
     * @return string|null
     */
    public function getAvatarUrlAttribute()
    {
        // return $this->avatar_public_id
        //     ? cloudinary()->getUrl($this->avatar_public_id)
        //     : null;
    }

    // public function hasPaymentMethod(): bool
    // {
    //     return $this->paymentMethods()->isNotEmpty();
    // }

    public function hasActiveSubscription(string $subscriptionName = 'default'): bool
    {
        return $this->subscribed($subscriptionName);
    }

    public function isOnTrial(string $subscriptionName = 'default'): bool
    {
        return $this->onTrial($subscriptionName);
    }
}
