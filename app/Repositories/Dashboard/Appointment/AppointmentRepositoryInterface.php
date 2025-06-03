<?php

namespace App\Repositories\Dashboard\Appointment;

use App\Models\Appointment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface AppointmentRepositoryInterface
{
    /**
     * Get paginated appointments with optional filters
     */
    public function index(Request $request): LengthAwarePaginator;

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
    public function update($id, array $data): Appointment;

    /**
     * Delete appointment
     */
    public function destroy($id): bool;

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
    public function bulkUpdate(array $appointments): Collection;
}
