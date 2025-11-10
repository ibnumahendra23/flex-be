<?php

namespace App\Repositories\Dashboard\Project;

use App\Enums\InvoiceStatusEnum;
use App\Enums\ProjectStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Models\Project;
use App\Models\ProjectAppointment;
use App\Models\ProjectCost;
use App\Models\ProjectDocument;
use App\Models\ProjectInvoice;
use App\Models\ProjectLead;
use App\Models\ProjectPhoto;
use App\Models\ProjectStaff;
use App\Models\ProjectTask;
use DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function index($request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = Project::where('company_id', $mainCompany->id)->with('address', 'company')
            ->filter($filters)
            ->search($search, $lead);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listSummary(): array
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        $invoice = Project::where('company_id', $mainCompany->id);
        $total_project = (clone $invoice)->count();

        $active_project = (clone $invoice)->where('status', ProjectStatusEnum::ACTIVE->value)->count();
        $average_budget = (clone $invoice)->whereNot('status', ProjectStatusEnum::CANCELLED->value)->avg('budget');

        $success_project_count = (clone $invoice)
            ->where('status', ProjectStatusEnum::COMPLETED->value)
            ->count();
        $success_project_percentage = $total_project > 0
            ? round(($success_project_count / $total_project) * 100, 2)
            : 0;


        return [
            'active_project' => $active_project,
            'success_project_percentage' => $success_project_percentage,
            'average_budget' => round($average_budget, 2),
        ];
    }

    public function show($id): Project
    {
        return Project::findOrFail($id);
    }

    public function store(array $input): Project
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            throw new \Exception('User does not have a main company.');
        }

        return DB::transaction(function () use ($input, $mainCompany) {
            $input['company_id'] = $mainCompany->id;
            $project = Project::create($input);

            $project->address()->create($input['address'] ?? []);

            // create project leads
            if (!empty($input['leads'])) {
                $this->createOrUpdateLeads($project, $input);
            }
            // create project quotes
            if (!empty($input['quotes'])) {
                $this->createOrUpdateQuotes($project, $input);
            }
            // create project agreements
            if (!empty($input['agreements'])) {
                $this->createOrUpdateAgreement($project, $input);
            }
            // create project invoices
            if (!empty($input['invoices'])) {
                $this->createOrUpdateInvoice($project, $input);
            }
            // create project staffs
            if (!empty($input['staffs'])) {
                $this->createOrUpdateStaffs($project, $input);
            }
            // create project materials
            if (!empty($input['materials'])) {
                $this->createOrUpdateMaterials($project, $input);
            }
            // create project transports
            if (!empty($input['transports'])) {
                $this->createOrUpdateTransports($project, $input);
            }
            // create project photos
            if (!empty($input['photos'])) {
                $this->createOrUpdatePhoto($project, $input);
            }

            return $project;
            // return $project->load('address', 'project_leads', 'project_quotes', 'project_agreements', 'project_invoices', 'staffs');
        });
    }

    public function update(Project $data, array $input): Project
    {
        $data->update($input);
        return $data;
    }

    public function destroy(Project $project, bool $force = false): Project
    {
        if ($force && $project->trashed()) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }
    public function getByIds(array $ids): Collection
    {
        return Project::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function createOrUpdateLeads(Project $project, array $input)
    {
        foreach ($input['leads'] as $itemId) {
            $project->projectLeads()->create(['lead_id' => $itemId]);
        }
    }
    public function createOrUpdateQuotes(Project $project, array $input)
    {
        foreach ($input['quotes'] as $itemId) {
            $project->projectQuotes()->create(['quote_id' => $itemId]);
        }
    }
    public function createOrUpdateAgreement(Project $project, array $input)
    {
        foreach ($input['agreements'] as $itemId) {
            $project->projectAgreements()->create(['agreement_id' => $itemId]);
        }
    }
    public function createOrUpdateInvoice(Project $project, array $input)
    {
        foreach ($input['invoices'] as $itemId) {
            $project->projectInvoices()->create(['invoice_id' => $itemId]);
        }
    }
    public function createOrUpdateStaffs(Project $project, array $input)
    {
        // $existingIds = $project->projectStaffs->pluck('user_id')->toArray();
        // $idTodelete = array_diff($existingIds, $input['staffs']);
        // if (!empty($idTodelete)) {
        //     $project->projectStaffs()->whereIn('user_id', $idTodelete)->delete();
        // }
        foreach ($input['staffs'] as $itemId) {
            $project->projectStaffs()->create([
                'company_users_id' => $itemId
            ]);
        }
    }
    public function createOrUpdateMaterials(Project $project, array $input)
    {
        $existingIds = $project->projectMaterials->pluck('id')->toArray();
        $idTodelete = array_diff($existingIds, $input['materials']);
        if (!empty($idTodelete)) {
            $project->projectMaterials()->whereIn('id', $idTodelete)->delete();
        }
        foreach ($input['materials'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectMaterials()->create($itemId);
            }
        }
    }
    public function createOrUpdateTransports(Project $project, array $input)
    {
        $existingIds = $project->projectTransports->pluck('id')->toArray();
        $idTodelete = array_diff($existingIds, $input['transports']);
        if (!empty($idTodelete)) {
            $project->projectTransports()->whereIn('id', $idTodelete)->delete();
        }
        foreach ($input['transports'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectTransports()->create($itemId);
            }
        }
    }

    public function createOrUpdatePhoto(Project $project, array $input)
    {
        // update project photo
        $allPhoto = $input['urls'] ?? [];
        if (!empty($input['photos']) && request()->hasFile('photos')) {

            $user = Auth::user();
            $mainCompany = $user->mainCompany();
            foreach (request()->file('photos') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'project_photos',
                    'company',
                    null
                );

                $project->projectPhotos()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
                $allPhoto[] = $attachmentData['url'];
            }
        }
        // delete project photo
        $existingAttachmentUrl = $project->projectPhotos->pluck('url', 'path')->toArray();
        $attachmentTodelete = array_diff($existingAttachmentUrl, $allPhoto);
        FileHelper::deleteMultipleFiles(array_keys($attachmentTodelete));
        $project->projectPhotos()->whereIn('url', array_values($attachmentTodelete))->delete();
    }

    public function listProjectNote(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $project->projectNotes()->with('createdBy', 'assignTo');

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectNote(Project $project, array $input): Collection
    {
        $user = Auth::user();
        $project->projectNotes()->create([
            'created_by' => $user->id,
            'assign_to' => $input['assign_to'],
            'notes' => $input['notes'],
        ]);
        return $project->fresh()->projectNotes;
    }

    public function overviewProject(Project $project): Project
    {
        $query = $project->load('address', 'project_leads');

        $query->total_document_quote = $query->project_quotes->sum(function ($quote) {
            return $quote->quoteAttachments->count();
        });

        $query->total_document_agreement = $query->project_agreements->sum(function ($agreements) {
            return $agreements->agremeentAttachments->count();
        });
        $query->total_document_invoice = $query->project_invoices->sum(function ($invoices) {
            return $invoices->invoiceAttachments->count();
        });

        return $query;
    }

    public function detailSummary(Project $project): array
    {
        $budget = $project->budget;

        $totalRevenue =  $project->projectInvoices()->with('invoice')
            ->whereHas('invoice', function ($query) {
                $query->whereIn('status', [
                    InvoiceStatusEnum::PAID->value,
                    InvoiceStatusEnum::SENT->value
                ]);
            })->get()
            ->sum('invoice.total_amount');

        $totalCost = $project->costs()->sum('amount');

        return [
            'budget' => $budget,
            'revenue' => $totalRevenue,
            'costs' => (int) $totalCost,
            'profit' => $totalRevenue - $totalCost,
        ];
    }

    public function listProjectTasks(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $project->projectTasks()->with('createdBy', 'assignTo');

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectTasks(Project $project, array $input): ProjectTask
    {
        $input['created_by'] = Auth::user()->id;

        if ($input['end_date'] > $project->end_date) {
            throw new TranslatableException(
                422,
                'api.ERROR.TASK_END_DATE_GREATER_THAN_PROJECT_END_DATE',
                'api.ERROR.TASK_END_DATE_GREATER_THAN_PROJECT_END_DATE',
            );
        }
        return $project->projectTasks()->create($input);
    }

    public function updateProjectTasks(Project $project, array $input): ProjectTask
    {
        $projectTask = $project->projectTasks()->findOrFail($input['id']);
        $projectTask->update($input);
        return $projectTask;
    }

    public function destroyProjectTasks(ProjectTask $project, bool $force = false): ProjectTask
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }
    public function getTaskByIds(array $ids): Collection
    {
        return ProjectTask::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function listProjectUsers(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectStaff::where('project_id', $project->id)->with('employee.user', 'employee.company_user_role');
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectUsers(Project $project, array $input): Collection
    {
        foreach ($input['staffs'] as $value) {
            $isAlreadyExists = $project->projectStaffs()->where('company_users_id', $value)->exists();
            if ($isAlreadyExists) {
                continue;
            }
            $project->projectStaffs()->create([
                'company_users_id' => $value
            ]);
        };
        return $project->fresh()->projectStaffs;
    }
    public function getUserByIds(array $ids): Collection
    {
        return ProjectStaff::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectUsers(ProjectStaff $project, bool $force = false): ProjectStaff
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }


    public function listProjectPhotos(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectPhoto::where('project_id', $project->id);
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectPhotos(Project $project, array $input): Collection
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $collection = collect();
        // create agreement photos
        if (request()->hasFile('photos')) {
            foreach (request()->file('photos') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'project_photos',
                    'company',
                    null
                );

                $collection->add(
                    $project->projectPhotos()->create([
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ])
                );
            }
        }
        return $collection;
    }
    public function getPhotoByIds(array $ids): Collection
    {
        return ProjectPhoto::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectPhotos(ProjectPhoto $project, bool $force = false): ProjectPhoto
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }


    public function listProjectDocuments(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectDocument::where('project_id', $project->id);

        if ($request->type === 'quote') {
            $query->with('quoteAttachments');
        }

        if ($request->type === 'agreement') {
            $query->with('agreementAttachments');
        }

        if ($request->type === 'invoice') {
            $query->with('invoiceAttachments');
        }

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function storeProjectDocuments(Project $project, array $input): Collection
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $collection = collect();
        // create agreement documents
        if (request()->hasFile('documents')) {
            foreach (request()->file('documents') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'project_documents',
                    'company',
                    null
                );

                $collection->add(
                    $project->projectDocuments()->create([
                        'type' => $input['type'],
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ])
                );
            }
        } else {
            foreach ($input['type_id'] as $value) {
                $collection->add(
                    $project->projectDocuments()->create([
                        'type' => $input['type'],
                        'type_id' => $value,
                    ])
                );
            }
        }
        return $collection;
    }
    public function getDocumentByIds(array $ids): Collection
    {
        return ProjectDocument::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectDocuments(ProjectDocument $project, bool $force = false): ProjectDocument
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }

    public function listProjectAppointments(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectAppointment::where('project_id', $project->id)->with('appointment');
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectAppointments(Project $project, array $input): Collection
    {
        foreach ($input['appointments'] as $value) {
            $isAlreadyExists = $project->projectAppointments()->where('appointment_id', $value)->exists();
            if ($isAlreadyExists) {
                continue;
            }
            $project->projectAppointments()->create([
                'appointment_id' => $value
            ]);
        };
        return $project->fresh()->projectAppointments;
    }
    public function getAppoinmentByIds(array $ids): Collection
    {
        return ProjectAppointment::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectAppointments(ProjectAppointment $project, bool $force = false): ProjectAppointment
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }

    public function listProjectCosts(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectCost::where('project_id', $project->id)->with('cost');
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectCosts(Project $project, array $input): Collection
    {
        foreach ($input['costs'] as $value) {
            $isAlreadyExists = $project->projectCosts()->where('cost_id', $value)->exists();
            if ($isAlreadyExists) {
                continue;
            }
            $project->projectCosts()->create([
                'cost_id' => $value
            ]);
        };
        return $project->fresh()->projectCosts;
    }
    public function getCostByIds(array $ids): Collection
    {
        return ProjectCost::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectCosts(ProjectCost $project, bool $force = false): ProjectCost
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }

    public function listProjectLeads(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = ProjectLead::where('project_id', $project->id)->with('lead.address');
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectLeads(Project $project, array $input): Collection
    {
        foreach ($input['leads'] as $value) {
            $isAlreadyExists = $project->projectLeads()->where('lead_id', $value)->exists();
            if ($isAlreadyExists) {
                continue;
            }
            $project->projectLeads()->create([
                'lead_id' => $value
            ]);
        };
        return $project->fresh()->projectLeads;
    }
    public function getLeadByIds(array $ids): Collection
    {
        return ProjectLead::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }
    public function destroyProjectLeads(ProjectLead $project, bool $force = false): ProjectLead
    {
        if ($force) {
            $project->forceDelete();
        } else {
            $project->delete();
        }

        return $project;
    }

    public function profitCalculation(Project $project): array
    {
        $totalRevenue =  $project->projectInvoices()->with('invoice')
            ->whereHas('invoice', function ($query) {
                $query->whereIn('status', [
                    InvoiceStatusEnum::PAID->value,
                    InvoiceStatusEnum::SENT->value
                ]);
            })->get()
            ->sum('invoice.total_amount');

        $totalCost = $project->costs()->sum('amount');

        return [
            'revenue' => $totalRevenue,
            'costs' => (int) $totalCost,
            'profit' => $totalRevenue - $totalCost,
            'financial_overview' => [],
            'cost_specification' => [],
        ];
    }
}
