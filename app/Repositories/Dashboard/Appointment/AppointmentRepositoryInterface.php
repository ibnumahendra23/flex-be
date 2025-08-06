<?php

namespace App\Repositories\Dashboard\Appointment;

use App\Models\Appointment;
use App\Models\AppointmentNote;
use App\Models\AppointmentTask;
use App\Models\CompanyTeam;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface AppointmentRepositoryInterface
{
    /**
     * Get paginated appointments with optional filters
     */
    public function index(Request $request): array;
    public function listAppointmentDays(Request $request): LengthAwarePaginator;

    /**
     * Get appointment by ID
     */
    public function show($id): Appointment;

    /**
     * Create new appointment
     */
    public function store(array $data): Appointment;

    /**
     * Update appointment
     */
    public function update(Appointment $appointment, array $data): Appointment;

    /**
     * Delete appointment
     */
    public function destroy(Appointment $appointment, bool $force = false): Appointment;
    public function getByIds(array $ids): Collection;

    /**
     * Confirm an appointment
     */
    public function confirm($id, string $confirmedById): Appointment;

    /**
     * Reschedule an appointment
     */
    public function reschedule($id, array $data): Appointment;

    /**
     * Get appointments for calendar view
     */
    public function calendar(Request $request): Collection;

    /**
     * Get team availability
     */
    public function teamAvailability(Request $request): array;

    /**
     * Get optimized route for appointments
     */
    public function optimizeRoute(Request $request): array;

    /**
     * Get dashboard appointment statistics
     */
    public function dashboard(Request $request): array;

    /**
     * Bulk update appointments
     */
    public function listAppointmentTasks(CompanyTeam $team_id, $request): LengthAwarePaginator;
    public function storeAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask;
    public function updateAppointmentTasks(CompanyTeam $team_id, array $input): AppointmentTask;
    public function destroyAppointmentTasks(AppointmentTask $task, bool $force = false): AppointmentTask;
    public function getAppointmentTaskByIds(array $ids): Collection;

    public function listAppointmentTeams(CompanyTeam $team, Request $request): LengthAwarePaginator;

    public function listAppointmentNotes(Appointment $appointment, $request): LengthAwarePaginator;
    public function storeAppointmentNote(Appointment $appointment, array $input): AppointmentNote;
    public function destroyAppointmentNotes(AppointmentNote $note, bool $force = false): AppointmentNote;
    public function getAppointmentNoteByIds(array $ids): Collection;

    public function appointmentAutoAssign(array $input): Collection;
}
