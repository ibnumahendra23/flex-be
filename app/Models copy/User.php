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
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasUuids, SoftDeletes;

    public $incrementing = false;

    protected $guarded = ['id'];

    protected $keyType = 'string';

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
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'global_role_id');
    }

    /**
     * Get the company associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_users');
    }
    
    /**
     * Get the user's company primary
     * When the column in table company users is_main is 1
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function company(): HasOne
    {
        return $this->hasOne(CompanyUser::class)
            ->where('is_main', true);
    }

    // ======================================================================
    // METHODS
    // ======================================================================

    /**
     * Generate user verification code.
     * 
     * @return string
     */
    public function generateEmailVerificationCode(): string
    {
        return $this->email_verification_code = rand(100000, 999999);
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

    public function hasCompany(): bool
    {
        return $this->company()->exists();
    }

    public function hasCompanies(): bool
    {
        return $this->companies()->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(RoleEnum::Admin);
    }

    public function isCompany(): bool
    {
        return $this->hasRole(RoleEnum::Company);
    }

    public function isCustomer(): bool
    {
        return $this->hasRole(RoleEnum::Customer);
    }

    public function isEmployee(): bool
    {
        return $this->hasRole(RoleEnum::Employee);
    }

    public function getCompany(): ?Company
    {
        return $this->company()->first()?->company;
    }
}
