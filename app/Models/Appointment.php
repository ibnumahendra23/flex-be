<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'company_id',
        'team_id',
        'title',
        'description',
        'status',
        'appointment_type',
        'assigned_user_id',
        'priority',
        'estimated_duration',
    ];

    // protected $casts = [
    //     'date' => 'date',
    //     'start_time' => 'datetime:H:i',
    //     'end_time' => 'datetime:H:i',
    //     'coordinates' => 'array',
    //     'route_data' => 'array',
    //     'is_confirmed' => 'boolean',
    //     'confirmed_at' => 'datetime',
    //     'priority' => 'integer',
    //     'estimated_duration' => 'decimal:1',
    // ];

    // protected $dates = [
    //     'date',
    //     'confirmed_at',
    //     'created_at',
    //     'updated_at',
    //     'deleted_at',
    // ];

    public function appointmentLeads()
    {
        return $this->hasMany(AppointmentLead::class);
    }
    /**
     * Get the lead associated with the appointment.
     */
    public function lead(): BelongsToMany
    {
        return $this->belongsToMany(Lead::class, 'appointment_leads', 'appointment_id', 'lead_id');
    }

    public function appointmentDates()
    {
        return $this->hasMany(AppointmentDate::class);
    }

    /**
     * Get the company team assigned to the appointment.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(CompanyTeam::class, 'team_id');
    }

    /**
     * Get the user assigned to the appointment.
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /**
     * Get the user who confirmed the appointment.
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /**
     * Get the company through the lead relationship.
     */
    public function company()
    {
        return $this->hasOneThrough(
            Company::class,
            Lead::class,
            'id', // Foreign key on Lead model
            'id', // Foreign key on Company model
            'lead_id', // Local key on Appointment model
            'company_id' // Local key on Lead model
        );
    }

    /**
     * Scope: Filter by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by team type
     */
    public function scopeByTeamType($query, $teamType)
    {
        return $query->where('team_type', $teamType);
    }

    /**
     * Scope: Filter by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope: Filter by team
     */
    public function scopeByTeam($query, $teamId)
    {
        return $query->where('team_id', $teamId);
    }

    /**
     * Scope: Filter by assigned user
     */
    public function scopeByAssignedUser($query, $userId)
    {
        return $query->where('assigned_user_id', $userId);
    }

    /**
     * Scope: Only confirmed appointments
     */
    public function scopeConfirmed($query)
    {
        return $query->where('is_confirmed', true);
    }

    /**
     * Scope: Only unconfirmed appointments
     */
    public function scopeUnconfirmed($query)
    {
        return $query->where('is_confirmed', false);
    }

    /**
     * Get appointment duration in minutes
     */
    public function getDurationInMinutesAttribute()
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);
        return $end->diffInMinutes($start);
    }

    /**
     * Get full datetime for start
     */
    // public function getStartDatetimeAttribute()
    // {
    //     return \Carbon\Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->start_time);
    // }

    /**
     * Get full datetime for end
     */
    // public function getEndDatetimeAttribute()
    // {
    //     return \Carbon\Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->end_time);
    // }

    /**
     * Check if appointment is overdue
     */
    // public function getIsOverdueAttribute()
    // {
    //     if ($this->status === 'completed') {
    //         return false;
    //     }
        
    //     return $this->start_datetime->isPast();
    // }

    /**
     * Check if appointment can be confirmed
     */
    public function canBeConfirmed()
    {
        return !$this->is_confirmed && 
               in_array($this->status, ['scheduled', 'quote_request', 'warranty', 'new_assignment', 'extra_assignment']);
    }

    /**
     * Check if appointment can be rescheduled
     */
    public function canBeRescheduled()
    {
        return !in_array($this->status, ['completed', 'canceled']);
    }

    /**
     * Get priority label
     */
    public function getPriorityLabelAttribute()
    {
        $labels = [
            1 => 'Very Low',
            2 => 'Low',
            3 => 'Medium',
            4 => 'High',
            5 => 'Very High'
        ];

        return $labels[$this->priority] ?? 'Medium';
    }
}
