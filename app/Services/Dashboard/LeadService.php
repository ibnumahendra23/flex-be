<?php

namespace App\Services\Dashboard;

use App\Models\Lead;
use App\Repositories\Dashboard\Lead\LeadRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadService
{
    protected $repository;

    public function __construct(LeadRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request): LengthAwarePaginator
    {
        $data = Auth::user();
        return $this->repository->index($request, $data);
    }

    public function show(Lead $data): Lead
    {
        return $this->repository->show($data);
    }

    public function store(array $input): Lead
    {
        $data = Auth::user();
        return $this->repository->store($data, $input);
    }

    public function update(array $input, Lead $data): Lead
    {
        return $this->repository->update($data, $input);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $data = $this->repository->getByIds($ids);
        foreach ($data as $lead) {
            $this->repository->destroy($lead, $force);
        }
        return $data;
    }
}
