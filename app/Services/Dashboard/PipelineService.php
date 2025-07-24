<?php

namespace App\Services\Dashboard;

use App\Models\PipelineCard;
use App\Repositories\Dashboard\Pipeline\PipelineRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PipelineService
{

    public function __construct(
        protected PipelineRepositoryInterface $pipelineRepository
    ) {}

    public function listPipelineCard($request): LengthAwarePaginator
    {
        return $this->pipelineRepository->listPipelineCard($request);
    }

    public function storePipelineCard(array $data): PipelineCard
    {
        return $this->pipelineRepository->storePipelineCard($data);
    }

    public function updatePipelineCard(PipelineCard $pipelineCard, array $input): PipelineCard
    {

        return $this->pipelineRepository->updatePipelineCard($pipelineCard, $input);
    }

    public function destroyPipelineCard(array $ids, bool $force = false): Collection
    {
        $leads = $this->pipelineRepository->getPipelineCardByIds($ids);
        foreach ($leads as $lead) {
            $this->pipelineRepository->destroyPipelineCard($lead, $force);
        }
        
        return $leads;
    }
}
