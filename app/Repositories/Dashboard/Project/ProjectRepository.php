<?php

namespace App\Repositories\Dashboard\Project;

use App\Enums\ProjectStatusEnum;
use App\Models\Project;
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

        $user = auth()->user();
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
                foreach ($input['leads'] as $value) {
                    $project->projectLeads()->create([
                        'lead_id' => $value
                    ]);
                };
            }
            // $project->project_quotes()->createMany($input['quotes'] ?? []);
            // $project->project_agreements()->createMany($input['agreements'] ?? []);
            // $project->project_invoices()->createMany($input['invoices'] ?? []);
            // $project->project_staffs()->createMany($input['staffs'] ?? []);

            return $project->load('address', 'leads');
        });
    }

    public function update($id, array $data): Project
    {
        $project = $this->show($id);
        $project->update($data);
        return $project;
    }

    public function destroy($id): Project
    {
        $data = $this->show($id);
        $data->delete();
        return $data;
    }
}
