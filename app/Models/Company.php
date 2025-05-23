<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Cashier\Billable;

class Company extends Model
{
    use HasFactory, HasUuids, Billable;

    protected $guarded = ['id'];

    protected $keyType = 'string';


    // ======================================================================
    // RELATIONS
    // ======================================================================

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_users');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(CompanyTeam::class);
    }

    public function address(): HasOne
    {
        return $this->hasOne(CompanyAddress::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(CompanyPackageItem::class);
    }

    public function package(): HasOne
    {
        return $this->hasOne(CompanyPackageItem::class)
            ->where('is_active', true);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function leads(): BelongsToMany
    {
        return $this->belongsToMany(Lead::class, 'company_leads')
            ->using(CompanyLead::class)
            ->withPivot('status')
            ->withTimestamps();
    }

    public function hasActiveSubscription(string $subscriptionName = 'default'): bool
    {
        return $this->subscribed($subscriptionName);
    }

    /**
     * Get the user's Stripe customer ID.
     *
     * @return string|null
     */
    public function stripeCreateCustomer(): void
    {
        $this->createOrGetStripeCustomer([
            'address' => ['country' => 'NL'],
            'metadata' => [
                'company_id' => $this->id,
                'created_by' => $this->created_by,
            ],
            'description' => 'Initial Stripe customer for company: ' . $this->name,
        ]);
    }
}
