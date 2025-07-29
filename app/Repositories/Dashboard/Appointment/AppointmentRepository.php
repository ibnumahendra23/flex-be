<?php

namespace App\Repositories\Dashboard\Appointment;

use App\Exceptions\TranslatableException;
use App\Models\Appointment;
use App\Models\AppointmentDate;
use App\Models\AppointmentTask;
use App\Models\Company;
use App\Models\CompanyAgenda;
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
    public function index(Request $request): array
    {
        $type = $request->input('type');
        $filters = (array) $request->input('filters', []);
        $user = Auth::user();
        $company = $user->mainCompany();

        $companyAgenda = CompanyAgenda::where('company_id', $company->id)->get();

        $appointmentDates = AppointmentDate::with(['appointment', 'companyTeam'])
            ->whereHas('appointment', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                ->whereNull('deleted_at');
            })
            ->whereHas('companyTeam', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->filter($filters)
            ->orderBy('date', 'asc')
            ->get();

        // Transformasi ke bentuk array terstruktur
         $result = [];

        foreach ($appointmentDates as $slot) {
            $team = $slot->companyTeam;
            $appointment = $slot->appointment;
            $teamId = $team->id;
            $teamColor = $team->color ?? '#cccccc';
            $date = $slot->date;
            $time = $slot->time;

            // Inisialisasi tim jika belum ada
            if (!isset($result[$teamId])) {
                $result[$teamId] = [
                    'team_id' => $teamId,
                    'team_name' => $team->name,
                    'team_color' => $teamColor,
                    'slots' => [],
                    'created_at' => $team->created_at,
                    'updated_at' => $team->updated_at,
                ];
            }

            // Inisialisasi slot per tanggal
            $slotIndex = collect($result[$teamId]['slots'])->search(fn ($s) => $s['date'] === $date);

            if ($slotIndex === false) {
                $result[$teamId]['slots'][] = [
                    'date' => $date,
                    'slot_items' => [],
                ];
                $slotIndex = count($result[$teamId]['slots']) - 1;
            }

            // Cek apakah waktu sudah ada
            $slotItems =& $result[$teamId]['slots'][$slotIndex]['slot_items'];
            $timeIndex = collect($slotItems)->search(fn ($s) => $s['time'] === $time);

            $available = $companyAgenda->where('start_time', $time)->first();
            if($available){
                $available = $type === "sales" ? $available['sales_appointment'] : $available['executor_appointment'];
            }
            if ($timeIndex === false) {
                $slotItems[] = [
                    'time' => $time,
                    'count_appointment' => 1,
                    'available' => $available ? $available : 0,
                    'appointments' => [[
                        'id' => $appointment->id,
                        'title' => $appointment->title,
                        'description' => $appointment->description,
                        'status' => $appointment->status,
                        'created_at' => $appointment->created_at,
                        'updated_at' => $appointment->updated_at,
                        'address' => $appointment->address ? $appointment->address->address : null,
                    ]],
                ];
            } 
            else {
                $slotItems[$timeIndex]['count_appointment'] += 1;
                $slotItems[$timeIndex]['available'] = $type === "sales" ? $available['sales_appointment'] : $available['executor_appointment'];
                $slotItems[$timeIndex]['appointments'][] = [
                    'id' => $appointment->id,
                    'title' => $appointment->title,
                    'description' => $appointment->description,
                    'status' => $appointment->status,
                    'created_at' => $appointment->created_at,
                    'updated_at' => $appointment->updated_at,
                ];
            }
        }

        return array_values($result);
    }

    public function listAppointmentTeams(CompanyTeam $team, Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        if (!$team) {
            throw new TranslatableException(404, 'api.ERROR.TEAM.NOT_FOUND', 'api.ERROR.TEAM.NOT_FOUND');
        }
            
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        // dd($team->id);
        $query = Appointment::where('company_id', $mainCompany->id)->where('company_team_id', $team->id)->with('lead.address', 'appointmentDates')
        ->filter($filters)
        ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listAppointmentDays(Request $request): LengthAwarePaginator
    {
        $team_id  = $request->input('team_id');
        $date  = $request->input('date');
        $perPage = $request->input('per_page', 10);
        
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Appointment::where('company_id', $mainCompany->id)
        ->whereHas('appointmentDates', function ($query) use ($date, $team_id) {
            $query->where('date', $date);
            if (!empty($team_id)) {
                $query->where('company_team_id', $team_id);
            }else{
                $query->whereNull('company_team_id')->orWhere('company_team_id', '');
            }
        })
        ->with('lead.address', 'appointmentDates');

        return $query->paginate($perPage);
    }

    /**
     * Get appointment by ID
     */
    public function show($id): Appointment
    {
        return Appointment::with(['lead.address', 'appointmentDates'])
            ->findOrFail($id);
    }

    /**
     * Create new appointment
     */
    public function store(array $data): Appointment
    {
        $user = Auth::user();
        $companyId = $user->mainCompany()->id;

        
        // Check for scheduling conflicts
        // $this->checkSchedulingConflicts($data);

        return DB::transaction(function () use ($data, $companyId) {
            $data['company_id'] = $companyId;
            
            $appointment = Appointment::create($data);

            if (!empty($data['leads'])) {
                foreach ($data['leads'] as $value) {
                    $appointment->appointmentLeads()->create([
                        'lead_id' => $value
                    ]);
                };
            }

            foreach ($data['dates'] as $value) {
                if (!empty($value['date']) && !empty($value['time'])) {
                    // dd(Carbon::parse($value['time'])->format('H:i:s'));
                    $appointment->appointmentDates()->create([
                        'company_team_id' => $value['team_id'] ?? null,
                        'date' => Carbon::parse($value['date'])->format('Y-m-d'),
                        'time' => Carbon::parse($value['time'])->format('H:i:s'),
                    ]);
                }
            }

            // create appointment address
            if (!empty($data['address'])) {
                $appointment->address()->create([
                    'street' => $data['address']['street'],
                    'postal_code' => $data['address']['postal_code'],
                    'house_number' => $data['address']['house_number'],
                    'house_number_addition' => $data['address']['house_number_addition'] ?? null,
                    'city' => $data['address']['city'],
                    'province' => $data['address']['province'] ?? null,
                ]);
            }
            
            return $appointment->load(['lead.address', 'appointmentDates']);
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

        // update appointment leads
        if (!empty($data['leads'])) {
            $existingLeadIds = $appointment->appointmentLeads->pluck('lead_id')->toArray();
            $leadTodelete = array_diff($existingLeadIds, $data['leads']);
            if (!empty($leadTodelete)) {
                $appointment->appointmentLeads()->whereIn('lead_id', $leadTodelete)->delete();
            }
            foreach ($data['leads'] as $leadIds) {
                if (!in_array($leadIds, $existingLeadIds)) {
                    $appointment->appointmentLeads()->create(['lead_id' => $leadIds]);
                }
            }
        }

        // update appointment dates
        if (!empty($data['dates'])) {
            $appointment->appointmentDates()->delete();
            foreach ($data['dates'] as $value) {
                $appointment->appointmentDates()->create([
                    'company_team_id' => $value['team_id'],
                    'date' => Carbon::parse($value['date'])->format('Y-m-d'),
                    'time' => Carbon::parse($value['time'])->format('H:i:s'),
                ]);
            }
        }

        // update appointment address
            if (!empty($data['address']['street']) && !empty($data['address']['postal_code']) && !empty($data['address']['house_number']) && !empty($data['address']['city'])) {
                $agreementAddress = $appointment->address()->first();
                if (!$agreementAddress) {
                    $appointment->address()->create([
                        'street' => $data['address']['street'],
                        'postal_code' => $data['address']['postal_code'],
                        'house_number' => $data['address']['house_number'],
                        'house_number_addition' => $data['address']['house_number_addition'] ?? null,
                        'city' => $data['address']['city'],
                        'province' => $data['address']['province'] ?? null,
                    ]);
                } else {
                    $agreementAddress->update($data['address']);
                }
            }
        
        return $appointment->fresh(['lead', 'appointmentDates']);
    }

    public function getByIds(array $ids): Collection
    {
        return Appointment::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroy(Appointment $appointment, bool $force = false): Appointment
    {
        if ($force && $appointment->trashed()) {
            $appointment->forceDelete();
        } else {
            $appointment->delete();
        }

        return $appointment;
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
    public function statusUpdate(array $appointment): Appointment
    {
        $appointment = $this->show($appointment['appointment_id']);
        $appointment->status = $appointment['status'];

        $appointment->save();

        return $appointment;
    }

    public function teamUpdate(array $input): AppointmentDate
    {
        $appointmentDate = AppointmentDate::findOrFail($input['appointment_date_id']);
        $appointmentDate->company_team_id = $input['team_id'];

        $appointmentDate->save();

        return $appointmentDate->load('appointment');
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

    public function listAppointmentTasks(CompanyTeam $team_id, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        if (!CompanyTeam::where('id', $team_id->id)->exists()) {
            throw new \Exception('Team not found');
        }

        $query = AppointmentTask::where('company_team_id', $team_id->id);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask
    {
        if (!CompanyTeam::where('id', $team_id->id)->exists()) {
            throw new \Exception('Team not found');
        }

        $input['company_team_id'] = $team_id->id;
        $input['created_by'] = Auth::user()->id;
        return AppointmentTask::create($input);
    }

    public function updateAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask
    {
        if (!CompanyTeam::where('id', $team_id->id)->exists()) {
            throw new \Exception('Team not found');
        }

        $projectTask = AppointmentTask::findOrFail($input['id']);
        $projectTask->update($input);
        return $projectTask;
    }

    public function destroyAppointmentTasks(AppointmentTask $task, bool $force = false): AppointmentTask
    {
        
        if ($force) {
            $task->forceDelete();
        } else {
            $task->delete();
        }

        return $task;
    }
    public function getAppointmentTaskByIds(array $ids): Collection
    {
        return AppointmentTask::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }
}
