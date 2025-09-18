<?php

namespace App\Services\Dashboard;

use App\Models\Cost;
use App\Repositories\Dashboard\Cost\CostRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CostService
{

    public function __construct(
        protected CostRepositoryInterface $costRepository
    ) {}

    public function index($request): LengthAwarePaginator
    {
        return $this->costRepository->index($request);
    }

    public function show(Cost $data): Cost
    {
        return $this->costRepository->show($data);
    }

    public function storeCostByAi($responseByAi, $request): Cost
    {
        return $this->costRepository->storeCostByAi($responseByAi, $request);
    }

    public function store(array $data): Cost
    {
        return $this->costRepository->store($data);
    }

    public function update(Cost $cost, array $input): Cost
    {
        return $this->costRepository->update($cost, $input);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->costRepository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->costRepository->destroy($lead, $force);
        }

        return $leads;
    }

    public function attachments(Cost $data, array $input): Cost
    {
        return $this->costRepository->attachments($data, $input);
    }
    public function listAttachments(Cost $data, $request): LengthAwarePaginator
    {
        return $this->costRepository->listAttachments($data, $request);
    }
}
