<?php

namespace App\Services\Dashboard;

use App\Models\Appointment;
use App\Models\AppointmentDate;
use App\Models\AppointmentNote;
use App\Models\AppointmentTask;
use App\Models\CompanyTeam;
use App\Repositories\Dashboard\Appointment\AppointmentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentService
{
    protected $repository;

    public function __construct(AppointmentRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated appointments
     */
    public function index(Request $request): array
    {
        return $this->repository->index($request);
    }

    public function listAppointmentTeams(CompanyTeam $team, Request $request): LengthAwarePaginator
    {
        return $this->repository->listAppointmentTeams($team, $request);
    }

    public function listAppointmentDays(Request $request): LengthAwarePaginator
    {
        return $this->repository->listAppointmentDays($request);
    }

    /**
     * Get appointment by ID
     */
    public function show($id): Appointment
    {
        return $this->repository->show($id);
    }

    /**
     * Create new appointment
     */
    public function store(array $data): Appointment
    {
        return $this->repository->store($data);
    }

    /**
     * Update appointment
     */
    public function update(Appointment $appointment, array $data): Appointment
    {
        return $this->repository->update($appointment, $data);
    }

    /**
     * Delete appointment
     */
    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroy($lead, $force);
        }
        
        return $leads;
    }

    /**
     * Confirm an appointment
     */
    public function confirm($id): Appointment
    {
        $user = Auth::user();
        return $this->repository->confirm($id, $user->id);
    }

    /**
     * Reschedule an appointment
     */
    public function reschedule($id, array $data): Appointment
    {
        return $this->repository->reschedule($id, $data);
    }

    /**
     * Get appointments for calendar view
     */
    public function calendar(Request $request): Collection
    {
        return $this->repository->calendar($request);
    }

    /**
     * Get team availability
     */
    public function teamAvailability(Request $request): array
    {
        return $this->repository->teamAvailability($request);
    }

    /**
     * Get optimized route for appointments
     */
    public function optimizeRoute(Request $request): array
    {
        return $this->repository->optimizeRoute($request);
    }

    /**
     * Get dashboard appointment statistics
     */
    public function dashboard(Request $request): array
    {
        return $this->repository->dashboard($request);
    }

    /**
     * Bulk update appointments
     */
    public function listAppointmentTasks(CompanyTeam $team_id, $request): LengthAwarePaginator
    {
        return $this->repository->listAppointmentTasks($team_id, $request);
    }

    public function storeAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask
    {
        return $this->repository->storeAppointmentTasks($team_id, $input);
    }
    public function updateAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask
    {
        return $this->repository->updateAppointmentTasks($team_id, $input);
    }
    public function destroyAppointmentTasks(CompanyTeam $team_id, array $ids, bool $force = false): Collection
    {
        if (!CompanyTeam::where('id', $team_id->id)->exists()) {
            throw new \Exception('Team not found');
        }

        $tasks = $this->repository->getAppointmentTaskByIds($ids);
        foreach ($tasks as $task) {
            $this->repository->destroyAppointmentTasks($task, $force);
        }
        
        return $tasks;
    }

    public function listAppointmentNotes(Appointment $data, $request): LengthAwarePaginator
    {
        return $this->repository->listAppointmentNotes($data, $request);
    }

    public function storeAppointmentNote(Appointment $data, array $input): AppointmentNote
    {
        return $this->repository->storeAppointmentNote($data, $input);
    }
    public function destroyAppointmentNotes(Appointment $data, array $ids, bool $force = false): Collection
    {
        if (!Appointment::where('id', $data->id)->exists()) {
            throw new \Exception('Appointment not found');
        }

        $notes = $this->repository->getAppointmentNoteByIds($ids);
        foreach ($notes as $note) {
            $this->repository->destroyAppointmentNotes($note, $force);
        }
        
        return $notes;
    }

    public function appointmentAutoAssign(array $input): Collection
    {
        return $this->repository->appointmentAutoAssign($input);
    }
}
