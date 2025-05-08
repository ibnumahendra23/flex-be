<?php

namespace App\Services\Dashboard;

use App\DTOs\Dashboard\LeadDTO;
use App\Models\Lead;
use App\Repositories\Dashboard\Lead\LeadRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class LeadService
{
    protected $repository;

    public function __construct(LeadRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function show(Lead $data): Lead
    {
        return $this->repository->show($data);
    }

    public function store(LeadDTO $dto): Lead
    {
        $lead = $this->repository->store($dto);
        $lead->address()->create($dto->address());
        return $lead->load('address');
    }

    public function update(LeadDTO $dto, Lead $data): Lead
    {
        $updated = $this->repository->update($dto, $data);
        $updated->address()->updateOrCreate([], $dto->address());
        return $updated->load('address');
    }

    public function destroy(Lead $lead): Lead
    {
        return $this->repository->destroy($lead);
    }
}
