<?php

namespace App\Http\Controllers\Dashboard;

use App\Exceptions\TranslatableException;
use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Services\Dashboard\AppointmentService;
use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\Dashboard\Appointment\StoreAppointmentNoteRequest;
use App\Http\Requests\Dashboard\Appointment\StoreAppointmentRequest;
use App\Http\Requests\Dashboard\Appointment\StoreAppointmentTaskRequest;
use App\Http\Requests\Dashboard\Appointment\UpdateAppointmentRequest;
use App\Http\Requests\Dashboard\Appointment\UpdateAppointmentTaskRequest;
use App\Http\Requests\DeleteMultipleRequest;
use App\Http\Resources\AppointmentDetailResource;
use App\Http\Resources\AppointmentNoteResource;
use App\Http\Resources\AppointmentTaskResource;
use App\Http\Resources\AppointmentTeamResource;
use App\Models\CompanyTeam;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Spatie\Holidays\Holidays;

/**
 * @OA\Tag(
 *     name="Appointment",
 *     description="Appointment management endpoints"
 * )
 */
class AppointmentController extends Controller
{
    protected $service;
    protected string $moduleName = 'appointment';

    public function __construct(AppointmentService $appointmentService)
    {
        $this->service = $appointmentService;
    }

    /**
     * @OA\Get(
     *     path="/api/appointments",
     *     tags={"Appointment"},
     *     summary="List all appointments",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointments fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/AppointmentResource")),
     *                 @OA\Property(property="links", type="object"),
     *                 @OA\Property(property="meta", type="object")
     *             ),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('view', Appointment::class);

        // $filters = $request->only([
        //     'status', 'team_type', 'team_id', 'assigned_user_id', 
        //     'start_date', 'end_date', 'priority', 'is_confirmed'
        // ]);

        $res = $this->service->index($request);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function listAppointmentTeams(CompanyTeam $team_id, Request $request): JsonResponse
    {
        $this->authorize('viewDayPlanning', Appointment::class);
        $res = $this->service->listAppointmentTeams($team_id, $request);

        return ResponseHelper::success(
            paginate_with_resource(AppointmentTeamResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    public function listAppointmentDays(Request $request): JsonResponse
    {
        $res = $this->service->listAppointmentDays($request);

        return ResponseHelper::success(
            paginate_with_resource(AppointmentDetailResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/appointments",
     *     tags={"Appointment"},
     *     summary="Create a new appointment",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreAppointmentRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Created",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=201),
     *             @OA\Property(property="message", type="string", example="Appointment created."),
     *             @OA\Property(property="result", ref="#/components/schemas/AppointmentResource"),
     *             @OA\Property(property="errors", oneOf={
     *                 @OA\Schema(type="array", @OA\Items(type="string")),
     *                 @OA\Schema(type="object"),
     *                 @OA\Schema(type="null")
     *             }, example=null)
     *         )
     *     )
     * )
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $this->authorize('create', Appointment::class);
        $res = $this->service->store($request->validated());
        return ResponseHelper::success(new AppointmentResource($res), ModuleLangHelper::get($this->moduleName, 'store'));
    }

    /**
     * @OA\Get(
     *     path="/api/appointments/{id}",
     *     tags={"Appointment"},
     *     summary="Display the specified appointment",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointment fetched successfully."),
     *             @OA\Property(property="result", ref="#/components/schemas/AppointmentResource")
     *         )
     *     )
     * )
     */
    public function show(Appointment $appointment): JsonResponse
    {
        // $this->authorize('view', $appointment);
        $res = $this->service->show($appointment->id);
        return ResponseHelper::success(new AppointmentResource($res), ModuleLangHelper::get($this->moduleName, 'show'));
    }

    /**
     * @OA\Put(
     *     path="/api/appointments/{id}",
     *     tags={"Appointment"},
     *     summary="Update the specified appointment",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateAppointmentRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updated",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointment updated."),
     *             @OA\Property(property="result", ref="#/components/schemas/AppointmentResource")
     *         )
     *     )
     * )
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('update', Appointment::class);
        $res = $this->service->update($appointment, $request->validated());
        return ResponseHelper::success(new AppointmentResource($res), ModuleLangHelper::get($this->moduleName, 'update'));
    }

    /**
     * @OA\Delete(
     *     path="/api/appointments/{id}",
     *     tags={"Appointment"},
     *     summary="Remove the specified appointment",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=204,
     *         description="Deleted",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=204),
     *             @OA\Property(property="message", type="string", example="Appointment deleted."),
     *             @OA\Property(property="result", type="null", example=null)
     *         )
     *     )
     * )
     */
    public function destroy(DeleteMultipleRequest $request): JsonResponse
    {
        $this->authorize('delete', Appointment::class);
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroy($ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/appointments/{id}/confirm",
     *     tags={"Appointment"},
     *     summary="Confirm an appointment",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Confirmed",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointment confirmed."),
     *             @OA\Property(property="result", ref="#/components/schemas/AppointmentResource")
     *         )
     *     )
     * )
     */
    public function confirm(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('update', $appointment);
        $res = $this->service->confirm($appointment->id);
        return ResponseHelper::success(new AppointmentResource($res), ModuleLangHelper::get($this->moduleName, 'confirm'));
    }

    /**
     * @OA\Post(
     *     path="/api/appointments/{id}/reschedule",
     *     tags={"Appointment"},
     *     summary="Reschedule an appointment",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="date", type="string", format="date"),
     *             @OA\Property(property="start_time", type="string", format="time"),
     *             @OA\Property(property="end_time", type="string", format="time"),
     *             @OA\Property(property="reason", type="string", nullable=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rescheduled",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointment rescheduled."),
     *             @OA\Property(property="result", ref="#/components/schemas/AppointmentResource")
     *         )
     *     )
     * )
     */
    public function reschedule(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('update', $appointment);

        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'reason' => 'nullable|string|max:500'
        ]);

        $res = $this->service->reschedule(
            $appointment->id,
            $request->only(['date', 'start_time', 'end_time', 'reason'])
        );

        return ResponseHelper::success(new AppointmentResource($res), ModuleLangHelper::get($this->moduleName, 'reschedule'));
    }

    /**
     * @OA\Get(
     *     path="/api/appointments/calendar",
     *     tags={"Appointment"},
     *     summary="Get appointments for a specific date range (calendar view)",
     *     @OA\Parameter(name="start_date", in="query", required=true, @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="end_date", in="query", required=true, @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="team_type", in="query", required=false, @OA\Schema(type="string", enum={"sales", "installation"})),
     *     @OA\Parameter(name="team_id", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="assigned_user_id", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Calendar appointments fetched successfully."),
     *             @OA\Property(property="result", type="array", @OA\Items(ref="#/components/schemas/AppointmentResource"))
     *         )
     *     )
     * )
     */
    public function calendar(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'team_type' => 'nullable|in:sales,installation',
            'team_id' => 'nullable|uuid|exists:company_teams,id',
            'assigned_user_id' => 'nullable|uuid|exists:users,id'
        ]);

        $this->authorize('viewAny', Appointment::class);
        $company = $request->user()->mainCompany();

        $appointments = $this->service->calendar(
            $company->id,
            $request->start_date,
            $request->end_date,
            $request->only(['team_type', 'team_id', 'assigned_user_id'])
        );

        return ResponseHelper::success(
            AppointmentResource::collection($appointments),
            ModuleLangHelper::get($this->moduleName, 'calendar')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/appointments/team-availability",
     *     tags={"Appointment"},
     *     summary="Get team availability for appointment scheduling",
     *     @OA\Parameter(name="date", in="query", required=true, @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="team_type", in="query", required=true, @OA\Schema(type="string", enum={"sales", "installation"})),
     *     @OA\Parameter(name="team_id", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="duration", in="query", required=false, @OA\Schema(type="number", minimum=0.5, maximum=24)),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Team availability fetched successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="availability", type="array")
     *             )
     *         )
     *     )
     * )
     */
    public function teamAvailability(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'team_type' => 'required|in:sales,installation',
            'team_id' => 'nullable|uuid|exists:company_teams,id',
            'duration' => 'nullable|numeric|min:0.5|max:24' // hours
        ]);

        $this->authorize('viewAny', Appointment::class);
        $company = $request->user()->mainCompany();

        $availability = $this->service->teamAvailability(
            $company->id,
            $request->date,
            $request->team_type,
            $request->team_id,
            $request->duration ?? 1
        );

        return ResponseHelper::success(
            ['availability' => $availability],
            ModuleLangHelper::get($this->moduleName, 'team_availability')
        );
    }

    /**
     * @OA\Post(
     *     path="/api/appointments/optimize-route",
     *     tags={"Appointment"},
     *     summary="Get route optimization for appointments",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="date", type="string", format="date"),
     *             @OA\Property(property="team_id", type="string"),
     *             @OA\Property(property="appointment_ids", type="array", @OA\Items(type="string"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Route optimized successfully."),
     *             @OA\Property(property="result", type="object",
     *                 @OA\Property(property="optimized_route", type="array")
     *             )
     *         )
     *     )
     * )
     */
    public function optimizeRoute(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'team_id' => 'required|uuid|exists:company_teams,id',
            'appointment_ids' => 'required|array',
            'appointment_ids.*' => 'uuid|exists:appointments,id'
        ]);

        $this->authorize('viewAny', Appointment::class);
        $company = $request->user()->mainCompany();

        $optimizedRoute = $this->service->optimizeRoute(
            $company->id,
            $request->date,
            $request->team_id,
            $request->appointment_ids
        );

        return ResponseHelper::success(
            ['optimized_route' => $optimizedRoute],
            ModuleLangHelper::get($this->moduleName, 'optimize_route')
        );
    }

    /**
     * @OA\Get(
     *     path="/api/appointments/dashboard",
     *     tags={"Appointment"},
     *     summary="Get appointments dashboard data",
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Dashboard data fetched successfully."),
     *             @OA\Property(property="result", type="object")
     *         )
     *     )
     * )
     */
    public function dashboard(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Appointment::class);
        $company = $request->user()->mainCompany();
        $dashboardData = $this->service->dashboard($company->id);
        return ResponseHelper::success($dashboardData, ModuleLangHelper::get($this->moduleName, 'dashboard'));
    }

    /**
     * @OA\Post(
     *     path="/api/appointments/bulk-update",
     *     tags={"Appointment"},
     *     summary="Bulk update appointments",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="appointment_ids", type="array", @OA\Items(type="string")),
     *             @OA\Property(property="updates", type="object",
     *                 @OA\Property(property="status", type="string", nullable=true),
     *                 @OA\Property(property="team_id", type="string", nullable=true),
     *                 @OA\Property(property="assigned_user_id", type="string", nullable=true),
     *                 @OA\Property(property="priority", type="integer", nullable=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="code", type="integer", example=200),
     *             @OA\Property(property="message", type="string", example="Appointments updated successfully."),
     *             @OA\Property(property="result", type="array", @OA\Items(ref="#/components/schemas/AppointmentResource"))
     *         )
     *     )
     * )
     */
    public function listAppointmentTasks(Request $request, CompanyTeam $team_id): JsonResponse
    {
        $res = $this->service->listAppointmentTasks($team_id, $request);
        return ResponseHelper::success(
            paginate_with_resource(AppointmentTaskResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_appointment_task')
        );
    }
    public function storeAppointmentTasks(StoreAppointmentTaskRequest $request, CompanyTeam $team_id): JsonResponse
    {
        $res = $this->service->storeAppointmentTasks($team_id, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_appointment_task'));
    }

    public function updateAppointmentTasks(UpdateAppointmentTaskRequest $request, CompanyTeam $team_id): JsonResponse
    {
        $res = $this->service->updateAppointmentTasks($team_id, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'update_appointment_task'));
    }
    public function destroyAppointmentTasks(DeleteMultipleRequest $request, CompanyTeam $team_id): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyAppointmentTasks($team_id, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function downloadPdf(CompanyTeam $team_id): Response
    {
        if (!$team_id) {
            throw new TranslatableException(
                404,
                'api.ERROR.TEAM.NOT_FOUND',
                'api.ERROR.TEAM.NOT_FOUND'
            );
        }
        $data = ['title' => 'Appointment', 'content' => 'This is the report content.'];
        $pdf = Pdf::loadView('pdf.appointment', $data); // Assuming 'pdf.report' is your Blade view
        return $pdf->download('appointment.pdf'); // This triggers the download
    }

    public function listAppointmentNotes(Appointment $data,  Request $request): JsonResponse
    {
        $res = $this->service->listAppointmentNotes($data, $request);

        return ResponseHelper::success(
            paginate_with_resource(AppointmentNoteResource::class, $res),
            ModuleLangHelper::get($this->moduleName, 'index_note')
        );
    }

    public function storeAppointmentNote(StoreAppointmentNoteRequest $request, Appointment $data): JsonResponse
    {
        $res = $this->service->storeAppointmentNote($data, $request->validated());
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'store_appointment_note'));
    }

    public function destroyAppointmentNotes(DeleteMultipleRequest $request, Appointment $data): JsonResponse
    {
        $ids = $request->validated('ids');
        $force = filter_var($request->query('force', false), FILTER_VALIDATE_BOOLEAN);
        $res = $this->service->destroyAppointmentNotes($data, $ids, $force);

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'destroy_multiple')
        );
    }

    public function appointmentAutoAssign(Request $request): JsonResponse
    {
        $request = $request->validate([
            'date' => 'required'
        ]);
        $res = $this->service->appointmentAutoAssign($request);
        return ResponseHelper::success($res, ModuleLangHelper::get($this->moduleName, 'auto_assign'));
    }
}
