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
use Illuminate\Database\Eloquent\SoftDeletes;


use App\Enums\RoleEnum;
use App\Traits\EmployeeHasPermission;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class User
 * 
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property string $language
 * @property string|null $avatar_url
 * @property string|null $avatar_public_id
 * @property Carbon|null $email_verified_at
 * @property int|null $email_verification_code
 * @property Carbon|null $email_verification_code_expires_at
 * @property string|null $remember_token
 * @property string|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $global_role_id
 * 
 * @property Role|null $role
 * @property Collection|CompanyCustomer[] $company_customers
 * @property Collection|CompanyInvitation[] $company_invitations
 * @property Collection|Company[] $companies
 *
 * @package App\Models
 */
class User extends Authenticatable implements HasLocalePreference, MustVerifyEmail
{
	use HasApiTokens, HasFactory, Notifiable, HasUuids, SoftDeletes, EmployeeHasPermission;

	protected $table = 'users';
	public $incrementing = false;

	protected $casts = [
		'email_verified_at' => 'datetime',
		'email_verification_code' => 'int',
		'email_verification_code_expires_at' => 'datetime'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'phone',
		'password',
		'language',
		'avatar_url',
		'avatar_public_id',
		'email_verified_at',
		'email_verification_code',
		'email_verification_code_expires_at',
		'remember_token',
		'global_role_id'
	];

	public function role()
	{
		return $this->belongsTo(Role::class, 'global_role_id');
	}

	public function company_customers()
	{
		return $this->hasMany(CompanyCustomer::class);
	}

	public function company_invitations()
	{
		return $this->hasMany(CompanyInvitation::class, 'invited_by');
	}

	public function companies()
	{
		return $this->belongsToMany(Company::class, 'company_users')
			->withPivot('id', 'company_user_role_id', 'status', 'is_owner', 'is_main', 'joined_at')
			->withTimestamps();
	}

	public function company_user()
	{
		return $this->belongsTo(CompanyUser::class, 'id', 'user_id');
	}

	public function mainCompany()
	{
		return $this->companies()->wherePivot('is_main', true)->first();
	}

	public function hasMainCompany(): bool
	{
		return $this->companies()->wherePivot('is_main', true)->exists();
	}

	public function isCompanyOwner(): bool
	{
		return $this->companies()->wherePivot('is_owner', true)->exists();
	}

	public function assignedAppointments()
	{
		return $this->hasMany(Appointment::class, 'assigned_user_id');
	}

	public function confirmedAppointments()
	{
		return $this->hasMany(Appointment::class, 'confirmed_by');
	}

	public function teams()
	{
		return $this->belongsToMany(CompanyTeam::class, 'company_team_users')
			->withPivot('role', 'permissions', 'is_active', 'joined_at')
			->withTimestamps();
	}

	public function company()
	{
		return $this->mainCompany();
	}

	public function subscribed()
	{
		$company = $this->mainCompany();
		return Subscription::where('company_id', $company->id)
			->where('trial_ends_at', '>', now())
			->whereIn('stripe_status', ['active', 'trialing'])
			->first();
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
	 * Generate user verification code.
	 * 
	 * @return string
	 */
	public function generateEmailVerificationCode(): string
	{
		return $this->email_verification_code = rand(100000, 999999);
	}

	// public function getAccess(): ?string
    // {
	// 	// Get role name
	// 	$role_name = $this->role->name ?? null;

	// 	// Admin Redirect
	// 	if ($role_name === RoleEnum::Admin->value) {
	// 		return '1';
	// 	}

	// 	// Company Redirect
	// 	if ($role_name === RoleEnum::Company->value) {
	// 		// If has main company redirect to "/"
	// 		if ($this->hasMainCompany()) {
	// 			return '2';
	// 		}

	// 		// If not has main company redirect to "/company/setup"
	// 		return '3';
	// 	}

	// 	// Employee Redirect
	// 	if ($role_name === RoleEnum::Employee->value) {
	// 		$type = $this->company_user()->first()->company_user_role->name ?? null;
	// 		// If type administrator redirect to "/"
	// 		if ($type === 'administrator') {
	// 			return '4';
	// 		}

	// 		// If type sales redirect to "/"
	// 		if ($type === 'sales') {
	// 			return '5';
	// 		}
	// 	}
	// 	return null;
    // }

	public function employeeType(): ?string
	{
		return $this->company_user()
			->with('company_user_role')
			->first()?->company_user_role?->name;
	}

	public function getAccess(): ?string
	{
		$role = $this->role->name ?? null;

		return match ($role) {
			RoleEnum::Admin->value    => '1',
			RoleEnum::Company->value  => $this->hasMainCompany() ? '2' : '3',
			RoleEnum::Employee->value => match ($this->employeeType()) {
				'administrator' => '4',
				'sales'         => '5',
				default         => null,
			},
			default => null,
		};
	}
}
