<?php

namespace App\Services\Dashboard;

use App\DTOs\Dashboard\LeadDTO;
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
        $user = Auth::user();
        return $this->repository->index($request, $user);
    }

    public function show(Lead $data): Lead
    {
        return $this->repository->show($data);
    }

    public function store(LeadDTO $dto): Lead
    {
        $user = Auth::user();
        return $this->repository->store($dto, $user);
    }

    public function update(LeadDTO $dto, Lead $data): Lead
    {
        return $this->repository->update($dto, $data);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroy($lead, $force);
        }
        return $leads;
    }
}
