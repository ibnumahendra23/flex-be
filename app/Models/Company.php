<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Billable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

/**
 * Class Company
 * 
 * @property string $id
 * @property string $name
 * @property string|null $description
 * @property string|null $vat_number
 * @property string|null $kvk_number
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $website
 * @property string|null $logo_url
 * @property string|null $logo_public_id
 * @property string $status
 * @property string|null $stripe_id
 * @property string|null $pm_type
 * @property string|null $pm_last_four
 * @property Carbon|null $trial_ends_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|CompanyAddress[] $company_addresses
 * @property Collection|CompanyBank[] $company_banks
 * @property Collection|CompanyCustomer[] $company_customers
 * @property Collection|CompanyDomain[] $company_domains
 * @property Collection|CompanyInvitation[] $company_invitations
 * @property Collection|Lead[] $leads
 * @property Collection|PackageItem[] $package_items
 * @property Collection|CompanyPosition[] $company_positions
 * @property Collection|CompanyTeam[] $company_teams
 * @property Collection|CompanyUserRole[] $company_user_roles
 * @property Collection|User[] $users
 * @property Collection|Project[] $projects
 * @property Collection|Subscription[] $subscriptions
 *
 * @package App\Models
 */
class Company extends Model
{
	use HasFactory;
	use HasUuids;
	use Billable;

	protected $table = 'companies';
	public $incrementing = false;

	protected $casts = [
		'trial_ends_at' => 'datetime'
	];

	protected $fillable = [
		'name',
		'description',
		'vat_number',
		'kvk_number',
		'phone',
		'email',
		'website',
		'logo_url',
		'logo_public_id',
		'status',
		'stripe_id',
		'pm_type',
		'pm_last_four',
		'trial_ends_at'
	];

	public function company_addresses()
	{
		return $this->hasMany(CompanyAddress::class);
	}

	public function latest_address()
	{
		return $this->hasOne(CompanyAddress::class)->latest();
	}

	public function company_banks()
	{
		return $this->hasMany(CompanyBank::class);
	}

	public function company_customers()
	{
		return $this->hasMany(CompanyCustomer::class);
	}

	public function company_domains()
	{
		return $this->hasMany(CompanyDomain::class);
	}

	public function company_invitations()
	{
		return $this->hasMany(CompanyInvitation::class);
	}

	public function company_products()
	{
		return $this->hasMany(CompanyProduct::class);
	}

	public function leads()
	{
		return $this->hasMany(Lead::class);
	}

	public function package_items()
	{
		return $this->belongsToMany(PackageItem::class, 'company_package_items')
					->withPivot('id', 'is_active')
					->withTimestamps();
	}

	public function company_positions()
	{
		return $this->hasMany(CompanyPosition::class);
	}

	public function webhooks()
	{
		return $this->hasMany(Webhook::class);
	}

	public function company_teams()
	{
		return $this->hasMany(CompanyTeam::class);
	}

	public function company_user_roles()
	{
		return $this->hasMany(CompanyUserRole::class);
	}

	public function users()
	{
		return $this->belongsToMany(User::class, 'company_users')
					->withPivot('id', 'company_user_role_id', 'status', 'is_owner', 'is_main', 'joined_at')
					->withTimestamps();
	}

	public function projects()
	{
		return $this->hasMany(Project::class);
	}

	public function subscriptions()
	{
		return $this->hasMany(Subscription::class);
	}
	// public function company_user_work_days()
	// {
	// 	return $this->hasMany(WorkDay::class);
	// }

	public function company_user()
	{
		return $this->belongsTo(CompanyUser::class);
	}

	public function company_users()
	{
		return $this->hasMany(CompanyUser::class);
	}

	// public function work_days()
	// {
	// 	return $this->belongsToMany(WorkDay::class, 'company_user_work_days', 'company_user_id', 'work_day_id')
	// 			->withTimestamps();
	// }

	public function company_agendas(){
		return $this->hasMany(CompanyAgenda::class);
	}

	public function agenda_colors(){
		return $this->hasMany(CompanyAgendaColor::class);
	}

	public function work_agreement()
	{
		return $this->hasOne(WorkAgreement::class);
	}

	public function agreement_attachments()
	{
		return $this->hasMany(CompanyAgreementAttachment::class);
	}
	public function invoice_attachments()
	{
		return $this->hasMany(CompanyInvoiceAttachment::class);
	}
	public function quotation_attachments()
	{
		return $this->hasMany(CompanyQuotationAttachment::class);
	}
	public function company_signature()
	{
		return $this->hasOne(CompanySignature::class);
	}

	public function company_mail_template()
	{
		return $this->hasOne(CompanyMailTemplate::class);
	}

	public function company_reputation()
	{
		return $this->hasOne(CompanyReputation::class);
	}

	/**
     * Get the user's Stripe customer ID.
     *
     * @return string|null
     */
    public function stripeCreateCustomer(): void
    {
        $this->createOrGetStripeCustomer([
						'tax_exempt' => 'exempt',
            'address' => ['country' => 'NL'],
            'metadata' => [
                'company_id' => $this->id,
                'created_by' => $this->created_by,
            ],
            'description' => 'Initial Stripe customer for company: ' . $this->name,
        ]);
    }

		/**
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }
            if (is_array($value) && count($value) === 2 && $value[0] && $value[1]) {
                $query->whereBetween($field, [$value[0], $value[1]]);
            } else {
                // Default: where biasa
                $query->where($field, $value);
            }
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
			$search  = str_replace(',', '.', $search);

			$query->where(function (Builder $q) use ($search) {
					$q->where(function ($q) use ($search) {
							$q->where('name', 'like', "%{$search}%")
							->orWhereHas('users', function ($leadQuery) use ($search) {
									$leadQuery->where('name', 'like', "%{$search}%")
													->orWhere('email', 'like', "%{$search}%");
							})
							->orWhereHas('package_items.package', function ($leadQuery) use ($search) {
									$leadQuery->where('name', 'like', "%{$search}%");
							});
					});
			});

      return $query;
    }

		public function scopeSorts(Builder $query, array $sorts): Builder
    {
        foreach ($sorts as $column => $dir) {
            $direction = strtolower($dir) === 'asc' ? 'asc' : 'desc';
            if (Schema::hasColumn($this->getTable(), $column)) {
                $query->orderBy($column, $direction);
            }
        }

        return $query;
    }
}
