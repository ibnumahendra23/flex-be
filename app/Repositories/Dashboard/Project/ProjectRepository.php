<?php

namespace App\Repositories\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Helpers\FileHelper;
use App\Models\Project;
use App\Models\ProjectAppointment;
use App\Models\ProjectDocument;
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
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = Project::where('company_id', $mainCompany->id)->with('address', 'company')
        ->filter($filters)
        ->search($search);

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

    public function update($id, array $data): Project
    {
        $project = $this->show($id);
        $project->update($data);
        return $project;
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
        $existingIds = $project->projectLeads->pluck('lead_id')->toArray();
        $idTodelete = array_diff($existingIds, $input['leads']);
        if (!empty($idTodelete)) {
            $project->projectLeads()->whereIn('lead_id', $idTodelete)->delete();
        }
        foreach ($input['leads'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectLeads()->create(['lead_id' => $itemId]);
            }
        }
    }
    public function createOrUpdateQuotes(Project $project, array $input)
    {
        $existingIds = $project->projectQuotes->pluck('quote_id')->toArray();
        $idTodelete = array_diff($existingIds, $input['quotes']);
        if (!empty($idTodelete)) {
            $project->projectQuotes()->whereIn('quote_id', $idTodelete)->delete();
        }
        foreach ($input['quotes'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectQuotes()->create(['quote_id' => $itemId]);
            }
        }
    }
    public function createOrUpdateAgreement(Project $project, array $input)
    {
        $existingIds = $project->projectAgreements->pluck('agreement_id')->toArray();
        $idTodelete = array_diff($existingIds, $input['agreements']);
        if (!empty($idTodelete)) {
            $project->projectAgreements()->whereIn('agreement_id', $idTodelete)->delete();
        }
        foreach ($input['agreements'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectAgreements()->create(['agreement_id' => $itemId]);
            }
        }
    }
    public function createOrUpdateInvoice(Project $project, array $input)
    {
        $existingIds = $project->projectInvoices->pluck('invoice_id')->toArray();
        $idTodelete = array_diff($existingIds, $input['invoices']);
        if (!empty($idTodelete)) {
            $project->projectInvoices()->whereIn('invoice_id', $idTodelete)->delete();
        }
        foreach ($input['invoices'] as $itemId) {
            if (!in_array($itemId, $existingIds)) {
                $project->projectInvoices()->create(['invoice_id' => $itemId]);
            }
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
        $existingAttachmentUrl = $project->projectPhotos->pluck('url')->toArray();
        $attachmentTodelete = array_diff($existingAttachmentUrl, $allPhoto);
        $project->projectPhotos()->whereIn('url', $attachmentTodelete)->delete();   
    }

    public function listProjectNote(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $project->projectNotes();

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectNote(Project $project, array $input): Collection
    {
        return DB::transaction(function () use ($input, $project) {
            $inputNotes = $input['notes'];

            // Ambil ID dari input notes yang ada (yang ingin disimpan atau diupdate)
            $inputIds = collect($inputNotes)
                ->pluck('id')
                ->filter() // Hapus null / kosong
                ->toArray();

            // Ambil semua ID ProjectNote yang sudah ada di DB
            $existingIds = $project->projectNotes()->pluck('id')->toArray();

            // Hapus note yang sudah ada di DB tapi tidak dikirim dalam input
            $idsToDelete = array_diff($existingIds, $inputIds);
            if (!empty($idsToDelete)) {
                $project->projectNotes()->whereIn('id', $idsToDelete)->delete();
            }

            // Simpan atau update data
            foreach ($inputNotes as $noteData) {
                if (isset($noteData['id']) && in_array($noteData['id'], $existingIds)) {
                    // Update jika ID ada di DB
                    $project->projectNotes()->where('id', $noteData['id'])->update($noteData);
                } else {
                    // Buat baru jika tidak ada ID
                    $project->projectNotes()->create($noteData);
                }
            }

            // Return semua project notes terbaru
            return $project->fresh()->projectNotes;
        });
    }

    public function overviewProject(Project $project): Project
    {
        $query = $project->load('address', 'project_leads.address');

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
        return [
            'budget' => $project->budget,
            'income' => 0,
            'costs' => 0,
            'profit' => $project->profit,
        ];
    }

    public function listProjectTasks(Project $project, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $project->projectTasks();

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
        return $project->projectStaffs()->createMany($input['staffs']);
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

        $query = ProjectDocument::where('project_id', $project->id)->where('type', $request->type);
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
        }else{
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

        $query = ProjectAppointment::where('project_id', $project->id);
        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeProjectAppointments(Project $project, array $input): Collection
    {
        return $project->projectAppointments()->createMany($input['appointments']);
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

    public function profitCalculation(Project $project): array
    {
        return [
            'income' => 0,
            'cost' => 0,
            'profit' => 0,
            'financial_overview' => [],
            'cost_specification' => [],
        ];
    }


}
