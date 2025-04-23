<?php

namespace App\Repositories;

use App\DTOs\ProjectDTO;
use App\Models\Project;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAll()
    {
        return Project::all();
    }

    public function paginate($request)
    {
        $search = $request->search;
        $dateRange = $request->input('date', []);
        $searchDecimal = str_replace(',', '.', $search);

        return Project::query()
            // ->with('workdays')
            ->when($search, function ($query) use ($search, $searchDecimal) {
                $query->where(function ($q) use ($search, $searchDecimal) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    // ->orWhere('phone_number', 'like', "%{$search}%")
                    // ->orWhere('job_title', 'like', "%{$search}%")
                    // ->orWhere('hourly_rate', 'like', "%{$searchDecimal}%")
                    // ->orWhere('daily_rate', 'like', "%{$searchDecimal}%");
                });
            })
            // ->when(isset($dateRange['start_date']), function ($query) use ($dateRange) {
            //     $startDate = Carbon::parse($dateRange['start_date'])->startOfDay()->format('Y-m-d');
            //     $query->where(function ($q) use ($startDate) {
            //         $q->whereDate('start_date', '=', $startDate)
            //             ->orWhereDate('created_at', '=', $startDate);
            //     });
            // })
            ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
            ->paginate($request->input('per_page', 10));
    }

    public function find($id)
    {
        return Project::findOrFail($id);
    }

    public function findOrFail($id)
    {
        return Project::findOrFail($id);
    }

    public function create(ProjectDTO $dto): Project
    {
        return Project::create($dto->toArray());
    }

    public function update($id, ProjectDTO $dto): Project
    {
        $project = $this->findOrFail($id);
        $project->update($dto->toArray());
        return $project;
    }

    public function delete($id)
    {
        $project = $this->findOrFail($id);
        $project->delete();
        return $project;
    }
}
