<?php

namespace App\Services\Dashboard;

use App\Models\Project;
use App\Models\ProjectNote;
use App\Models\ProjectPhoto;
use App\Models\ProjectStaff;
use App\Models\ProjectTask;
use App\Repositories\Dashboard\Project\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProjectService
{
    protected $repository;

    public function __construct(ProjectRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function listSummary(): array
    {
        return $this->repository->listSummary();
    }

    public function listSells($project, $request): LengthAwarePaginator
    {
        $type = $request->query('type', 'quote');

        $perPage = $request->input('per_page', 10);

        return match ($type) {
            'quote' => $project->project_quotes()->with('leads')->paginate($perPage),
            'agreement' => $project->project_agreements()->paginate($perPage),
            'invoice' => $project->project_invoices()->with('lead')->paginate($perPage),
        };
    }

    public function show($id): Project
    {
        return $this->repository->show($id);
    }

    public function store(array $input): Project
    {
        return $this->repository->store($input);
    }

    public function update(Project $data, array $input): Project
    {
        return $this->repository->update($data, $input);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroy($lead, $force);
        }

        return $leads;
    }

    public function listProjectNote(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectNote($project, $request);
    }

    public function storeProjectNote(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectNote($project, $input);
    }

    public function overviewProject(Project $project)
    {
        return $this->repository->overviewProject($project);
    }
    public function detailSummary(Project $project)
    {
        return $this->repository->detailSummary($project);
    }

    public function listProjectTasks(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectTasks($project, $request);
    }

    public function storeProjectTasks(Project $project, array $input): ProjectTask
    {
        return $this->repository->storeProjectTasks($project, $input);
    }
    public function updateProjectTasks(Project $project, array $input): ProjectTask
    {
        return $this->repository->updateProjectTasks($project, $input);
    }
    public function destroyProjectTasks(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getTaskByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectTasks($lead, $force);
        }

        return $leads;
    }

    public function listProjectUsers(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectUsers($project, $request);
    }

    public function storeProjectUsers(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectUsers($project, $input);
    }

    public function destroyProjectUsers(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getUserByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectUsers($lead, $force);
        }

        return $leads;
    }

    public function listProjectPhotos(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectPhotos($project, $request);
    }

    public function storeProjectPhotos(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectPhotos($project, $input);
    }

    public function destroyProjectPhotos(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getPhotoByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectPhotos($lead, $force);
        }

        return $leads;
    }

    public function listProjectDocuments(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectDocuments($project, $request);
    }

    public function storeProjectDocuments(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectDocuments($project, $input);
    }

    public function destroyProjectDocuments(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getDocumentByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectDocuments($lead, $force);
        }

        return $leads;
    }

    public function listProjectAppointments(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectAppointments($project, $request);
    }

    public function storeProjectAppointments(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectAppointments($project, $input);
    }

    public function destroyProjectAppointments(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getAppoinmentByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectAppointments($lead, $force);
        }

        return $leads;
    }

    public function listProjectCosts(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectCosts($project, $request);
    }

    public function storeProjectCosts(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectCosts($project, $input);
    }

    public function destroyProjectCosts(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getCostByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectCosts($lead, $force);
        }

        return $leads;
    }

    public function listProjectLeads(Project $project, $request): LengthAwarePaginator
    {
        return $this->repository->listProjectLeads($project, $request);
    }

    public function storeProjectLeads(Project $project, array $input): Collection
    {
        return $this->repository->storeProjectLeads($project, $input);
    }

    public function destroyProjectLeads(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getLeadByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyProjectLeads($lead, $force);
        }

        return $leads;
    }

    public function profitCalculation(Project $project): array
    {
        return $this->repository->profitCalculation($project);
    }
}
