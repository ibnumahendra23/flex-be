<?php

namespace App\Repositories\Dashboard\Appointment;

use App\Enums\AppointmentStatusEnum;
use App\Enums\AppointmentTypeEnum;
use App\Enums\InvoiceStatusEnum;
use App\Exceptions\TranslatableException;
use App\Mail\Appointment\AppointmentSend;
use App\Models\Appointment;
use App\Models\AppointmentDate;
use App\Models\AppointmentInvoice;
use App\Models\AppointmentNote;
use App\Models\AppointmentTask;
use App\Models\Company;
use App\Models\CompanyAgenda;
use App\Models\CompanyMailTemplate;
use App\Models\CompanyTeam;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Models\User;
use App\Repositories\Dashboard\Invoice\InvoiceRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    /**
     * Get paginated appointments with filters
     */
    public function index(Request $request): array
    {
        $type = $request->input('type');
        $lead  = $request->input('lead');
        $filters = (array) $request->input('filters', []);
        $search = $request->input('search');
        $user = Auth::user();
        $company = $user->mainCompany();

        // Ambil data appointment dengan relasi team
        $appointments = Appointment::where('company_id', $company->id)
            ->with(['team', 'address', 'time'])
            ->whereHas('team', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->filter($filters)
            ->search($search, $lead)
            ->get();

        $result = [];

        foreach ($appointments as $appointment) {
            $team = $appointment->team;
            $teamId = $team->id;
            $date = $appointment->date;
            $time = $appointment->time;

            if (!isset($result[$teamId])) {
                $result[$teamId] = [
                    'team_id' => $teamId,
                    'team_name' => $team->name,
                    'team_color' => $team->color ?? '#cccccc',
                    'slot_date' => [],
                    'created_at' => $team->created_at,
                    'updated_at' => $team->updated_at,
                ];
            }

            // Inisialisasi slot tanggal
            $slotIndex = collect($result[$teamId]['slot_date'])->search(fn($s) => $s['date'] === $date);

            if ($slotIndex === false) {
                $result[$teamId]['slot_date'][] = [
                    'date' => $date,
                    'slot_times' => [],
                ];
                $slotIndex = count($result[$teamId]['slot_date']) - 1;
            }

            $slotItems = &$result[$teamId]['slot_date'][$slotIndex]['slot_times'];

            // Cek apakah waktu ini sudah ada
            $timeIndex = collect($slotItems)->search(fn($s) => $s['time'] === $time);

            if ($timeIndex === false) {
                $slotItems[] = [
                    'time' => $time,
                    'appointments' => [[
                        'id' => $appointment->id,
                        'title' => $appointment->title,
                        'description' => $appointment->description,
                        'status' => $appointment->status,
                        'appointment_type' => $appointment->appointment_type,
                        'created_at' => $appointment->created_at,
                        'updated_at' => $appointment->updated_at,
                        'address' => $appointment->address ?? null,
                    ]],
                ];
            } else {
                $slotItems[$timeIndex]['appointments'][] = [
                    'id' => $appointment->id,
                    'title' => $appointment->title,
                    'description' => $appointment->description,
                    'status' => $appointment->status,
                    'appointment_type' => $appointment->appointment_type,
                    'created_at' => $appointment->created_at,
                    'updated_at' => $appointment->updated_at,
                    'address' => $appointment->address ?? null,
                ];
            }
        }

        return array_values($result);
    }



    public function listAppointmentTeams(CompanyTeam $team, Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        if (!$team) {
            throw new TranslatableException(404, 'api.ERROR.TEAM.NOT_FOUND', 'api.ERROR.TEAM.NOT_FOUND');
        }

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Appointment::where('company_id', $mainCompany->id)
            ->where('company_team_id', $team->id)
            ->with('lead.address', 'time')
            ->filter($filters)
            ->search($search, $lead);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listAppointmentDays(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $teamId = $request->input('company_team_id');
        $date = $request->input('date');

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Appointment::where('company_id', $mainCompany->id)
            ->with(['lead.address', 'address', 'time', 'team'])
            ->whereDate('date', $date);

        if (!empty($teamId)) {
            $query->where('company_team_id', $teamId);
        } else {
            $query->whereNull('company_team_id');
        };

        return $query->paginate($perPage);
    }

    /**
     * Get appointment by ID
     */
    public function show($id): Appointment
    {
        return Appointment::with(['lead.address', 'address', 'time', 'team'])
            ->findOrFail($id);
    }

    /**
     * Create new appointment
     */
    public function store(array $data): Appointment
    {
        $user = Auth::user();
        $companyId = $user->mainCompany()->id;
        $mainCompany = $user->mainCompany();

        return DB::transaction(function () use ($data, $companyId, $user, $mainCompany) {
            $appointments = collect($data['dates'])->map(function ($value) use ($data, $companyId, $user) {
                $appointment = Appointment::create([
                    'company_id' => $companyId,
                    'created_by' => $user->id,
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'status' => $data['status'],
                    'appointment_type' => $data['appointment_type'],
                    'assigned_user_id' => $data['assigned_user_id'] ?? null,
                    'company_team_id' => $value['company_team_id'] ?? null,
                    'date' => Carbon::parse($value['date'])->format('Y-m-d'),
                    'company_agenda_id' => $value['company_agenda_id'] ?? null
                ]);

                if (!empty($data['address'])) {
                    $appointment->address()->create($data['address']);
                }

                if (!empty($data['leads'])) {
                    $appointment->appointmentLeads()->createMany(
                        collect($data['leads'])->map(fn($leadId) => ['lead_id' => $leadId])
                    );

                    $lead = Lead::where('id', $data['leads'][0])->with('company')->first();
                    $mailTemplate = CompanyMailTemplate::where('type', 'appointment')->where('company_id', $companyId)->first();
                    Mail::to($lead->email)->queue(new AppointmentSend($lead, $appointment, $mailTemplate));
                }
                $pipeline = Pipeline::where('moduleable_id', $data['leads'][0])->get();
                $pipeline->each(function ($item) {
                    $item->on_deleted_at = now()->addDay(+1);
                    $item->save();
                });

                $OldAppointment = Appointment::whereHas('appointmentLeads', fn($q) => $q->where('lead_id', $data['leads'][0]))->get()->pluck('id')->toArray();
                if (!empty($OldAppointment)) {
                    $secondLast = $OldAppointment[count($OldAppointment) - 2] ?? $OldAppointment[count($OldAppointment) - 1];
                    $oldpipeline = Pipeline::where('moduleable_id', $secondLast)->get();

                    $oldpipeline->each(function ($item) {
                        $item->on_deleted_at = now()->addDay(+1);
                        $item->save();
                    });
                }


                $appointment->activities()->create([
                    'type' => 'appointment',
                    'lead_id' => $data['leads'][0]
                ]);
                return $appointment;
            });

            if (!empty($data['appointment_type']) && $data['appointment_type'] == AppointmentTypeEnum::WARRANTY->value) {
                $appointment->invoices()->createMany(
                    collect($data['invoices'])->map(fn($invoiceId) => ['invoice_id' => $invoiceId])
                );

                foreach ($data['invoices'] as $invoice) {
                    $invoice = Invoice::where('company_id', $companyId)->where('id', $invoice)->first();
                    $invoice->update([
                        'status' => InvoiceStatusEnum::WARRANTY->value
                    ]);
                    $invoice->pipelines()->create([
                        'company_id' => $companyId,
                        'pipeline_card_id' => PipelineCard::where('company_id', $companyId)->where('category', 'guaranteed_schedule')->first()->id,
                    ]);
                }
            }

            if (!empty($data['appointment_type']) && $data['appointment_type'] == AppointmentTypeEnum::CREDIT->value) {
                foreach ($data['invoices'] as $invoice) {
                    $invoice = Invoice::where('company_id', $companyId)->where('id', $invoice)->first();
                    $invoice->update([
                        'status' => InvoiceStatusEnum::CREDIT->value
                    ]);

                    // duplicate invoice from old invoice, set status to paid on database
                    $newInvoice = Invoice::create([
                        'company_id' => $companyId,
                        'created_by' => $user->id,
                        'status' => InvoiceStatusEnum::PAID->value,
                        'description' => $invoice->description,
                        'payment_date' => $invoice->payment_date,
                        'expiration_date' => $invoice->expiration_date,
                        'notes' => $invoice->notes,
                        'subtotal' => $invoice->subtotal * -1,
                        'vat_amount' => $invoice->vat_amount * -1,
                        'discount_amount' => $invoice->discount_amount,
                        'discount_type' => $invoice->discount_type,
                        'total_inc_vat' => $invoice->total_inc_vat * -1,
                        'total_amount' => $invoice->total_amount * -1,
                    ]);
                    $newInvoice->leads()->create([
                        'lead_id' => $invoice->leads()->first()->lead_id
                    ]);

                    $newInvoice->address()->create([
                        'street' => $invoice->address()->first()->street,
                        'postal_code' => $invoice->address()->first()->postal_code,
                        'house_number' => $invoice->address()->first()->house_number,
                        'house_number_addition' => $invoice->address()->first()->house_number_addition,
                        'city' => $invoice->address()->first()->city,
                        'province' => $invoice->address()->first()->province,
                    ]);

                    $newInvoice->items()->createMany($invoice->items()->get()->map(function ($item) {
                        return [
                            'product_id' => $item->product_id,
                            'title' => $item->title,
                            'description' => $item->description,
                            'quantity' => $item->quantity,
                            'unit_price' => $item->unit_price * -1,
                            'unit' => $item->unit,
                            'total' => $item->total * -1,
                            'vat_amount' => $item->vat_amount,
                        ];
                    }));

                    $newInvoice->invoiceAttachments()->createMany($invoice->invoiceAttachments()->get()->map(function ($attachment) {
                        return [
                            'name' => $attachment->name,
                            'url' => $attachment->url,
                            'path' => $attachment->path,
                        ];
                    }));
                    $stripe = Cashier::stripe();
                    // update old invoice on stripe with status uncollectible
                    $stripe->invoices->markUncollectible($invoice->stripe_invoice_id);


                    // create new invoice on stripe with negative amount
                    $dt = Carbon::parse($newInvoice['expiration_date'])->startOfDay();
                    $dueDate = Carbon::now()->startOfDay()->diffInDays($dt);
                    $coupon = null;
                    if ($newInvoice['discount_amount'] > 0) {
                        if ($newInvoice['discount_type'] === "percentage") {
                            $coupon = $stripe->coupons->create([
                                'duration' => 'once',
                                'percent_off' => $newInvoice['discount_amount'],
                                'name' => 'Discount',
                            ]);
                        } else {
                            $coupon = $stripe->coupons->create([
                                'duration' => 'once',
                                'amount_off' => (int)($newInvoice['discount_amount'] * 100),
                                'name' => 'Discount',
                                'currency' => 'eur',
                            ]);
                        }
                    }

                    $invoicePayload = [
                        'customer' => $mainCompany->stripe_id,
                        'auto_advance' => false,
                        'collection_method' => 'send_invoice',
                        'days_until_due' => $dueDate,
                        'description' => 'Invoice ' . $newInvoice['invoice_number'],
                    ];

                    if ($coupon) {
                        $invoicePayload['discounts'] = [['coupon' => $coupon->id]];
                    }

                    $remoteInvoice = $stripe->invoices->create($invoicePayload);

                    foreach ($newInvoice->items as $item) {
                        $baseAmount = (int) round($item->unit_price * 100);
                        $unitAmount = (int) round($baseAmount + ($baseAmount * ($item->vat_amount / 100)));

                        $stripe->invoiceItems->create([
                            'customer'    => $mainCompany->stripe_id,
                            'invoice'     => $remoteInvoice->id,
                            'unit_amount' => $unitAmount,
                            'quantity'    => (int) $item->quantity,
                            'currency'    => 'eur',
                            'description' => $item->title . ' - ( Tax ' . $item->vat_amount . '% )',
                        ]);
                    }

                    $remoteInvoice = $stripe->invoices->finalizeInvoice($remoteInvoice->id, []);
                    $stripe->invoices->sendInvoice($remoteInvoice->id, []);

                    $newInvoice->update([
                        'stripe_invoice_id' => $remoteInvoice->id,
                        'hosted_invoice_url' => $remoteInvoice->hosted_invoice_url,
                    ]);
                }
            }



            return $appointments->first()->load(['lead.address', 'address', 'time', 'team']);
        });
    }

    /**
     * Update appointment
     */
    public function update(Appointment $appointment, array $data): Appointment
    {

        // Check for scheduling conflicts if time/date changed
        // if (isset($data['date']) || isset($data['start_time']) || isset($data['end_time'])) {
        //     $this->checkSchedulingConflicts($data, $appointment->id);
        // }

        $user = Auth::user();
        $companyId = $user->mainCompany()->id;

        $appointment->update($data);

        if (!empty($data['status']) == AppointmentStatusEnum::FAILED->value) {
            $appointment->pipelines()->create([
                'company_id' => $companyId,
                'pipeline_card_id' => PipelineCard::where('company_id', $companyId)->where('category', 'callback_list')->first()->id,
            ]);
        }
        if (!empty($data['status']) == AppointmentStatusEnum::CANCELLED->value) {
            Pipeline::where('moduleable_id', $appointment->id)->update(['on_deleted_at' => now()->addDay(+1)]);
        }

        if (!empty($data['status']) == AppointmentStatusEnum::COMPLETED->value) {
            $appointment->invoices()->each(function ($invoice) {
                $invoice->update([
                    'status' => InvoiceStatusEnum::WARRANTY_SOLVED->value
                ]);
                Pipeline::whereIn('moduleable_id', [$invoice->invoice_id])->update(['on_deleted_at' => now()->addDay(+1)]);
            });
        }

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

        if (!empty($data['appointment_type']) && $data['appointment_type'] == AppointmentTypeEnum::WARRANTY->value) {
            AppointmentInvoice::whereIn('invoice_id', [$data['invoices']])->whereIn('appointment_id', [$appointment->id])->delete();
            Pipeline::whereIn('moduleable_id', [$data['invoices']])->update(['on_deleted_at' => now()->addDay(+1)]);

            $appointment->invoices()->createMany(
                collect($data['invoices'])->map(fn($invoiceId) => ['invoice_id' => $invoiceId])
            );

            foreach ($data['invoices'] as $invoice) {
                $invoice = Invoice::where('company_id', $companyId)->where('id', $invoice)->first();
                $invoice->update([
                    'status' => InvoiceStatusEnum::WARRANTY->value
                ]);
                $invoice->pipelines()->create([
                    'company_id' => $companyId,
                    'pipeline_card_id' => PipelineCard::where('company_id', $companyId)->where('category', 'guaranteed_schedule')->first()->id,
                ]);
            }
        }

        return $appointment->first()->load(['lead.address', 'address', 'time', 'team']);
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

    public function listAppointmentNotes(Appointment $appointment, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        if (!Appointment::where('id', $appointment->id)->exists()) {
            throw new \Exception('Team not found');
        }

        $query = AppointmentNote::where('appointment_id', $appointment->id);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }
    public function storeAppointmentNote(Appointment $appointment, array $input): AppointmentNote
    {
        if (!Appointment::where('id', $appointment->id)->exists()) {
            throw new \Exception('Appointment not found');
        }

        $input['appointment_id'] = $appointment->id;
        $input['created_by'] = Auth::user()->id;
        return AppointmentNote::create($input);
    }
    public function getAppointmentNoteByIds(array $ids): Collection
    {
        return AppointmentNote::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyAppointmentNotes(AppointmentNote $note, bool $force = false): AppointmentNote
    {

        if ($force) {
            $note->forceDelete();
        } else {
            $note->delete();
        }

        return $note;
    }

    public function appointmentAutoAssign(array $input): Collection
    {
        $user = Auth::user();
        $companyId = $user->mainCompany()->id;
        return DB::transaction(function () use ($companyId, $input) {
            // Step 1: Get all unassigned appointments
            $unassignedAppointments = Appointment::where('company_id', $companyId)
                ->whereDate('date', $input['date'])
                ->whereNull('company_team_id')
                ->get();

            // Step 2: Get all teams
            $teams = CompanyTeam::where('company_id', $companyId)->get();
            if ($teams->isEmpty()) {
                throw new \Exception("Tidak ada team yang tersedia.");
            }

            // Step 3: Create a mapping of appointments count per team
            $teamLoad = Appointment::select('company_team_id', DB::raw('count(*) as total'))
                ->where('company_id', $companyId)
                ->whereNotNull('company_team_id')
                ->groupBy('company_team_id')
                ->pluck('total', 'company_team_id')
                ->toArray();

            // Add teams without appointments to the array
            foreach ($teams as $team) {
                if (!isset($teamLoad[$team->id])) {
                    $teamLoad[$team->id] = 0;
                }
            }

            // Step 4: Loop through appointments and assign to the team with the smallest load
            foreach ($unassignedAppointments as $appointment) {
                // Get the team with the least number of appointments
                $teamId = collect($teamLoad)->sort()->keys()->first();

                // Assign the appointment to that team
                $appointment->update(['company_team_id' => $teamId]);

                // Update the team's load count
                $teamLoad[$teamId]++;
            }

            return $unassignedAppointments;
        });
    }
}
