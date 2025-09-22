<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Class CompanyInvitation
 * 
 * @property string $id
 * @property string $invited_by
 * @property string|null $team_id
 * @property string $company_id
 * @property string $email
 * @property string|null $role
 * @property Carbon|null $accepted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Company $company
 * @property User $user
 * @property CompanyTeam|null $company_team
 *
 * @package App\Models
 */
class CompanyInvitation extends Model
{
	use HasFactory;
	use HasUuids;
	protected $table = 'company_invitations';
	public $incrementing = false;

    protected $fillable = [
        'invited_by',
        'company_id',
        'company_user_role_id',
        'name',
        'email',
        'phone',
        'status',
        'token',
        'work_days',
        'day_rate',
        'start_time',
        'end_time',
        'accepted_at',
        'expired_at'
    ];

	protected $casts = [
		'accepted_at' => 'datetime'
	];

	protected $guarded = ['id'];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'invited_by');
	}

	public function company_team()
	{
		return $this->belongsTo(CompanyTeam::class, 'team_id');
	}

    public function roles()
	{
		return $this->belongsTo(CompanyUserRole::class,  'company_user_role_id', 'id');
	}

	/**
     * Apply multiple sort instructions as ['col1'=>'asc','col2'=>'desc']
     */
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

		/**
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }

            switch ($field) {
                case 'status':
                    $query->where('status', $value);
                    break;
                default:
                    // only apply if the column actually exists
                    if (Schema::hasColumn($this->getTable(), $field)) {
                        $query->where($field, $value);
                    }
            }
        }

        return $query;
    }
}
