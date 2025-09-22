<?php

namespace App\Repositories\Dashboard\Project;

use App\Models\Project;
use App\Models\ProjectAppoinment;
use App\Models\ProjectAppointment;
use App\Models\ProjectCost;
use App\Models\ProjectDocument;
use App\Models\ProjectLead;
use App\Models\ProjectPhoto;
use App\Models\ProjectStaff;
use App\Models\ProjectTask;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProjectRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function listSummary(): array;
    public function show($id): Project;
    public function store(array $data): Project;
    public function update(Project $data, array $input): Project;
    public function destroy(Project $project, bool $force = false): Project;
    public function getByIds(array $ids): Collection;

    public function listProjectNote(Project $project, $request): LengthAwarePaginator;
    public function storeProjectNote(Project $project, array $input): Collection;

    public function overviewProject(Project $project): Project;
    public function detailSummary(Project $project): array;

    public function listProjectTasks(Project $project, $request): LengthAwarePaginator;
    public function storeProjectTasks(Project $project, array $input): ProjectTask;
    public function updateProjectTasks(Project $project, array $input): ProjectTask;
    public function destroyProjectTasks(ProjectTask $project, bool $force = false): ProjectTask;
    public function getTaskByIds(array $ids): Collection;

    public function listProjectUsers(Project $project, $request): LengthAwarePaginator;
    public function storeProjectUsers(Project $project, array $input): Collection;
    public function getUserByIds(array $ids): Collection;
    public function destroyProjectUsers(ProjectStaff $project, bool $force = false): ProjectStaff;

    public function listProjectPhotos(Project $project, $request): LengthAwarePaginator;
    public function storeProjectPhotos(Project $project, array $input): Collection;
    public function getPhotoByIds(array $ids): Collection;
    public function destroyProjectPhotos(ProjectPhoto $project, bool $force = false): ProjectPhoto;

    public function listProjectDocuments(Project $project, $request): LengthAwarePaginator;
    public function storeProjectDocuments(Project $project, array $input): Collection;
    public function getDocumentByIds(array $ids): Collection;
    public function destroyProjectDocuments(ProjectDocument $project, bool $force = false): ProjectDocument;

    public function listProjectAppointments(Project $project, $request): LengthAwarePaginator;
    public function storeProjectAppointments(Project $project, array $input): Collection;
    public function getAppoinmentByIds(array $ids): Collection;
    public function destroyProjectAppointments(ProjectAppointment $project, bool $force = false): ProjectAppointment;

    public function listProjectCosts(Project $project, $request): LengthAwarePaginator;
    public function storeProjectCosts(Project $project, array $input): Collection;
    public function getCostByIds(array $ids): Collection;
    public function destroyProjectCosts(ProjectCost $project, bool $force = false): ProjectCost;

    public function listProjectLeads(Project $project, $request): LengthAwarePaginator;
    public function storeProjectLeads(Project $project, array $input): Collection;
    public function getLeadByIds(array $ids): Collection;
    public function destroyProjectLeads(ProjectLead $project, bool $force = false): ProjectLead;

    public function profitCalculation(Project $project): array;
}
