<?php

namespace App\Repositories\Dashboard\Appointment;

use App\Models\Appointment;
use App\Models\Company;
use App\Models\CompanyTeam;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    /**
     * Get paginated appointments with filters
     */
    public function index(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        $query = Appointment::query()
            ->whereHas('lead', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with(['lead', 'team', 'assignedUser', 'confirmedBy']);

        // Apply filters
        $filters = $request->all();
        
        if (!empty($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (!empty($filters['team_type'])) {
            $query->byTeamType($filters['team_type']);
        }

        if (!empty($filters['team_id'])) {
            $query->byTeam($filters['team_id']);
        }

        if (!empty($filters['assigned_user_id'])) {
            $query->byAssignedUser($filters['assigned_user_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->byDateRange($filters['start_date'], $filters['end_date']);
        }

        if (isset($filters['is_confirmed'])) {
            if ($filters['is_confirmed']) {
                $query->confirmed();
            } else {
                $query->unconfirmed();
            }
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('lead', function ($leadQuery) use ($search) {
                    $leadQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                ->orWhere('notes', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('date', 'asc')
                    ->orderBy('start_time', 'asc')
                    ->paginate($request->input('per_page', 20));
    }

    /**
     * Get appointment by ID
     */
    public function show($id): Appointment
    {
        return Appointment::with(['lead', 'team', 'assignedUser', 'confirmedBy'])
            ->findOrFail($id);
    }

    /**
     * Create new appointment
     */
    public function store(array $data): Appointment
    {
        $user = Auth::user();
        $companyId = $user->company_id;

        // Validate lead belongs to company
        $lead = Lead::where('id', $data['lead_id'])
               ->where('company_id', $companyId)
               ->firstOrFail();

        // Validate team belongs to company if provided
        if (!empty($data['team_id'])) {
            CompanyTeam::where('id', $data['team_id'])
                      ->where('company_id', $companyId)
                      ->firstOrFail();
        }

        // Check for scheduling conflicts
        $this->checkSchedulingConflicts($data);

        return DB::transaction(function () use ($data) {
            $appointment = Appointment::create($data);
            
            return $appointment->load(['lead', 'team', 'assignedUser']);
        });
    }

    /**
     * Update appointment
     */
    public function update($id, array $data): Appointment
    {
        $appointment = $this->show($id);
        
        // Check for scheduling conflicts if time/date changed
        if (isset($data['date']) || isset($data['start_time']) || isset($data['end_time'])) {
            $this->checkSchedulingConflicts($data, $appointment->id);
        }

        $appointment->update($data);
        
        return $appointment->fresh(['lead', 'team', 'assignedUser']);
    }

    /**
     * Delete appointment
     */
    public function destroy($id): bool
    {
        $appointment = $this->show($id);
        return $appointment->delete();
    }

    /**
     * Confirm an appointment
     */
    public function confirm($id, string $confirmedById): Appointment
    {
        $appointment = $this->show($id);
        
        if (!$appointment->canBeConfirmed()) {
            throw new \Exception('Appointment cannot be confirmed in its current state.');
        }

        $appointment->update([
            'is_confirmed' => true,
            'confirmed_at' => now(),
            'confirmed_by' => $confirmedById,
        ]);

        return $appointment->fresh(['lead', 'team', 'assignedUser', 'confirmedBy']);
    }

    /**
     * Reschedule an appointment
     */
    public function reschedule($id, array $data): Appointment
    {
        $appointment = $this->show($id);
        
        if (!$appointment->canBeRescheduled()) {
            throw new \Exception('Appointment cannot be rescheduled in its current state.');
        }

        // Check for scheduling conflicts
        $conflictData = [
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'team_id' => $appointment->team_id,
            'assigned_user_id' => $appointment->assigned_user_id,
        ];
        
        $this->checkSchedulingConflicts($conflictData, $appointment->id);

        $oldValues = [
            'date' => $appointment->date,
            'start_time' => $appointment->start_time,
            'end_time' => $appointment->end_time,
        ];

        $appointment->update([
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => 'rescheduled',
            'notes' => $appointment->notes . "\n\nRescheduled: " . ($data['reason'] ?? 'No reason provided'),
        ]);

        activity()
            ->performedOn($appointment)
            ->causedBy(auth()->user())
            ->withProperties([
                'old_values' => $oldValues,
                'new_values' => $data,
                'reason' => $data['reason'] ?? null,
            ])
            ->log('Appointment rescheduled');

        return $appointment->fresh(['lead', 'team', 'assignedUser']);
    }

    /**
     * Get appointments for calendar view
     */
    public function calendar(Request $request): Collection
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $teamId = $request->input('team_id');
        $userId = $request->input('user_id');

        $query = Appointment::query()
            ->whereHas('lead', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->with(['lead', 'team', 'assignedUser'])
            ->byDateRange($startDate, $endDate);

        if ($teamId) {
            $query->byTeam($teamId);
        }

        if ($userId) {
            $query->byAssignedUser($userId);
        }

        return $query->orderBy('date', 'asc')
                    ->orderBy('start_time', 'asc')
                    ->get();
    }

    /**
     * Get team availability
     */
    public function teamAvailability(Request $request): array
    {
        $date = $request->input('date');
        $teamId = $request->input('team_id');

        // Get team if specified
        $team = null;
        if ($teamId) {
            $team = CompanyTeam::with('members')->findOrFail($teamId);
        }

        // Get all appointments for the team on the given date
        $appointments = Appointment::where('date', $date)
            ->when($teamId, function ($query) use ($teamId) {
                $query->where('team_id', $teamId);
            })
            ->orderBy('start_time')
            ->get();

        // Format and return availability data
        return [
            'date' => $date,
            'team' => $team,
            'appointments' => $appointments,
            'available_slots' => $this->calculateAvailableTimeSlots($date, $appointments),
        ];
    }

    /**
     * Get optimized route for appointments
     */
    public function optimizeRoute(Request $request): array
    {
        $appointmentIds = $request->input('appointment_ids', []);
        $startingPoint = $request->input('starting_point');
        $endingPoint = $request->input('ending_point');

        // Get appointments with location data
        $appointments = Appointment::with(['lead.address'])
            ->whereIn('id', $appointmentIds)
            ->get();

        // Here you would implement routing optimization logic
        // For now, we'll return a simplified version
        return [
            'optimized_route' => $appointments,
            'total_distance' => 0,
            'total_time' => 0,
        ];
    }

    /**
     * Get dashboard appointment statistics
     */
    public function dashboard(Request $request): array
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        $period = $request->input('period', 'week');
        
        $startDate = null;
        $endDate = now();
        
        switch ($period) {
            case 'day':
                $startDate = now()->startOfDay();
                break;
            case 'week':
                $startDate = now()->startOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                break;
        }

        $query = Appointment::whereHas('lead', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->where('date', '>=', $startDate->format('Y-m-d'))
            ->where('date', '<=', $endDate->format('Y-m-d'));

        $total = $query->count();
        $completed = $query->clone()->where('status', 'completed')->count();
        $upcoming = $query->clone()->whereIn('status', ['scheduled', 'confirmed'])->count();
        $cancelled = $query->clone()->where('status', 'cancelled')->count();

        return [
            'period' => $period,
            'counts' => [
                'total' => $total,
                'completed' => $completed,
                'upcoming' => $upcoming,
                'cancelled' => $cancelled,
            ],
        ];
    }

    /**
     * Bulk update appointments
     */
    public function bulkUpdate(array $appointments): Collection
    {
        $updatedAppointments = collect();

        DB::transaction(function () use ($appointments, &$updatedAppointments) {
            foreach ($appointments as $appointmentData) {
                $appointment = $this->show($appointmentData['id']);
                $this->update($appointment->id, $appointmentData);
                $updatedAppointments->push($appointment->fresh());
            }
        });

        return $updatedAppointments;
    }

    /**
     * Check for scheduling conflicts
     */
    private function checkSchedulingConflicts(array $data, $excludeId = null): void
    {
        $date = $data['date'];
        $startTime = $data['start_time'];
        $endTime = $data['end_time'];
        $teamId = $data['team_id'] ?? null;
        $assignedUserId = $data['assigned_user_id'] ?? null;

        // Check if the team is already booked for this time
        if ($teamId) {
            $conflictQuery = Appointment::where('date', $date)
                ->where('team_id', $teamId)
                ->where(function ($query) use ($startTime, $endTime) {
                    // Overlapping time ranges
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                    });
                });

            if ($excludeId) {
                $conflictQuery->where('id', '!=', $excludeId);
            }

            $conflict = $conflictQuery->first();

            if ($conflict) {
                throw new \Exception('Team already has an appointment scheduled during this time.');
            }
        }

        // Check if the assigned user is already booked
        if ($assignedUserId) {
            $userConflictQuery = Appointment::where('date', $date)
                ->where('assigned_user_id', $assignedUserId)
                ->where(function ($query) use ($startTime, $endTime) {
                    // Overlapping time ranges
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>', $startTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>=', $endTime);
                    })->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '>=', $startTime)
                          ->where('end_time', '<=', $endTime);
                    });
                });

            if ($excludeId) {
                $userConflictQuery->where('id', '!=', $excludeId);
            }

            $userConflict = $userConflictQuery->first();

            if ($userConflict) {
                throw new \Exception('User already has an appointment scheduled during this time.');
            }
        }
    }

    /**
     * Calculate available time slots for a date
     */
    private function calculateAvailableTimeSlots(string $date, Collection $appointments): array
    {
        // Business hours
        $startHour = 9; // 9:00 AM
        $endHour = 17; // 5:00 PM
        
        // Create time slots in 30-minute increments
        $slots = [];
        for ($hour = $startHour; $hour < $endHour; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 30) {
                $time = sprintf('%02d:%02d:00', $hour, $minute);
                $endTime = $minute == 30 
                    ? sprintf('%02d:%02d:00', $hour + 1, 0)
                    : sprintf('%02d:%02d:00', $hour, 30);
                
                $isAvailable = true;
                
                // Check if slot conflicts with any appointments
                foreach ($appointments as $appointment) {
                    if (
                        ($time >= $appointment->start_time && $time < $appointment->end_time) ||
                        ($endTime > $appointment->start_time && $endTime <= $appointment->end_time) ||
                        ($time <= $appointment->start_time && $endTime >= $appointment->end_time)
                    ) {
                        $isAvailable = false;
                        break;
                    }
                }
                
                $slots[] = [
                    'start_time' => $time,
                    'end_time' => $endTime,
                    'available' => $isAvailable
                ];
            }
        }
        
        return $slots;
    }
}
