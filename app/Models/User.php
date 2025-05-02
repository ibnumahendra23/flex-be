<?php

namespace App\Models;

// use App\Models\Company;
// use App\Models\Role;
// use App\Models\CompanyUser;
use App\Enums\RoleEnum;
use Laravel\Sanctum\HasApiTokens;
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

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $keyType = 'string';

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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_verification_code_expires_at' => 'datetime',
        ];
    }


    // ======================================================================
    // RELATIONS
    // ======================================================================

    /**
     * Get the user's role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'global_role_id');
    }

    /**
     * Get the company associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_users');
    }


    /**
     * Get the user's company primary
     * When the column in table company users is_main is 1
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mainCompany()
    {
        return $this->hasOne(CompanyUser::class)
            ->where('is_main', true)
            ->with('company');
    }

    // ======================================================================
    // METHODS
    // ======================================================================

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
     * Check if the user has a specific role.
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(RoleEnum $roleName): bool
    {
        return $this->role?->name === $roleName->value;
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


    // has company
    public function hasMainCompany(): bool
    {
        return $this->mainCompany()->exists();
    }

    public function hasCompanies(): bool
    {
        return $this->companies()->exists();
    }
}
