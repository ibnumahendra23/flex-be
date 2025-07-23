<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class AppointmentDate extends Model
{
    use HasUuids;

    protected $fillable = [
        'appointment_id',
        'company_team_id',
        'date',
        'time'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function companyTeam()
    {
        return $this->belongsTo(CompanyTeam::class);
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
}
