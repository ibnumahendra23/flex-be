<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;


/**
 * Class Project
 * 
 * @property string $id
 * @property string $company_id
 * @property string $name
 * @property string|null $description
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Company $company
 *
 * @package App\Models
 */
class Project extends Model
{
	use SoftDeletes;
	use HasFactory;
	use HasUuids;
	protected $table = 'projects';
	public $incrementing = false;

	protected $fillable = [
		'company_id',
		'name',
		'description',
		'status',
		'start_date',
		'end_date',
		'budget',
		'project_number'
	];

	protected $casts = [
		'budget' => 'float',
	];

	public function company()
	{
		return $this->belongsTo(Company::class);
	}

	public function address()
	{
		return $this->hasOne(ProjectAddress::class);
	}

	public function projectLeads()
	{
		return $this->hasMany(ProjectLead::class);
	}
	public function project_leads()
	{
		return $this->belongsToMany(Lead::class, 'project_leads', 'project_id', 'lead_id');
	}
	public function projectQuotes()
	{
		return $this->hasMany(ProjectQuote::class);
	}
	public function project_quotes()
	{
		return $this->belongsToMany(Quote::class, 'project_quotes', 'project_id', 'quote_id');
	}
	public function projectAgreements()
	{
		return $this->hasMany(ProjectAgreement::class);
	}
	public function project_agreements()
	{
		return $this->belongsToMany(Agreement::class, 'project_agreements', 'project_id', 'agreement_id');
	}
	public function projectInvoices()
	{
		return $this->hasMany(ProjectInvoice::class);
	}
	public function project_invoices()
	{
		return $this->belongsToMany(Invoice::class, 'project_invoices', 'project_id', 'invoice_id');
	}
	public function projectStaffs()
	{
		return $this->hasMany(ProjectStaff::class, 'project_id', 'id');
	}
	// public function staffs()
	// {
	// 	return $this->belongsToMany(ProjectStaff::class, 'company_users', 'project_id', 'user_id');
	// }
	public function projectMaterials()
	{
		return $this->hasMany(ProjectMaterial::class);
	}
	public function projectTransports()
	{
		return $this->hasMany(ProjectTransport::class);
	}
	public function projectPhotos()
	{
		return $this->hasMany(ProjectPhoto::class);
	}
	public function projectDocuments()
	{
		return $this->hasMany(ProjectDocument::class);
	}
	public function projectNotes()
	{
		return $this->hasMany(ProjectNote::class);
	}
	public function projectTasks()
	{
		return $this->hasMany(ProjectTask::class);
	}
	public function projectAppointments()
	{
		return $this->hasMany(ProjectAppointment::class);
	}
	public function appointments()
	{
		return $this->belongsToMany(Appointment::class, 'project_appointments', 'project_id', 'appointment_id');
	}
	public function projectCosts()
	{
		return $this->hasMany(ProjectCost::class);
	}
	public function costs()
	{
		return $this->belongsToMany(Cost::class, 'project_costs', 'project_id', 'cost_id');
	}
	
	protected static function boot()
	{
		parent::boot();

		static::creating(function ($project) {
				if (empty($project->project_number)) {
						$project->project_number = self::generateProjectNumber();
				}
		});
	}
	/**
	 * Generate unique project number
	 */
	public static function generateProjectNumber(): string
	{
		$year = now()->year;
		$lastProject = self::where('project_number', 'like', "PRJ-{$year}-%")->withTrashed()->latest('id')->first();
		if ($lastProject) {
				$lastNumber = (int) substr($lastProject->project_number, -4);
				$newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
		} else {
				$newNumber = '0001';
		}

		return "PRJ-{$year}-{$newNumber}";
	}

	//------------------------ Scope ------------------------\\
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
            if (is_array($value) && count($value) === 2 && $value[0] && $value[1]) {
                $query->whereBetween($field, [$value[0], $value[1]]);
            } else {
                // Default: where biasa
                $query->where($field, $value);
            }
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search, ?string $leadId): Builder
    {
        if (strlen(trim($search)) === 0) {
            return $query;
        }

				// Kalau ada search
        if ($search !== '') {
					$search  = str_replace(',', '.', $search);

					$query->where(function (Builder $q) use ($search) {
							$q->where(function ($q) use ($search) {
									$q->Where('name', 'like', "%{$search}%")
										->orWhere('status', 'like', "%{$search}%")
										->orWhere('start_date', 'like', "%{$search}%")
										->orWhere('budget', 'like', "%{$search}%")
										->orWhere('profit', 'like', "%{$search}%")
										->orWhereHas('address', function ($leadQuery) use ($search) {
												$leadQuery->where('street', 'like', "%{$search}%")
																->orWhere('city', 'like', "%{$search}%");
										});
							});
					});
			}
			// Kalau ada leadId
        if (!is_null($leadId)) {
            $query->whereHas('leads', function (Builder $leadQuery) use ($leadId) {
                $leadQuery->where('leads.id', '=', $leadId);
            });
        }

        return $query;
    }
}
