<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use Illuminate\Http\Request;


class ProjectController extends Controller
{
    protected $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index()
    {
        return ProjectResource::collection($this->projectService->getAllProjects());
    }

    public function show($id)
    {
        return response()->json($this->projectService->getProject($id));
    }

    public function store(StoreProjectRequest $request)
    {
        $validated = $request->validated();
        $project = $this->projectService->createProject($validated);
        return response()->json($project, 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'sometimes|string',
            'description' => 'sometimes|string',
            'status'      => 'sometimes|in:pending,in_progress,completed',
            'lead_uuid'   => 'sometimes|uuid',
        ]);

        $project = $this->projectService->updateProject($id, $validated);
        return response()->json($project);
    }

    public function destroy($id)
    {
        $this->projectService->deleteProject($id);
        return response()->json(null, 204);
    }
}
