<?php

namespace App\Services\Dashboard;

use App\Models\Pipeline;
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

    //=================================== Pipeline ================================\\
    public function listPipelines(PipelineCard $data, $request): LengthAwarePaginator
    {
        return $this->pipelineRepository->listPipelines($data, $request);
    }
    public function storePipelines(array $data): Pipeline
    {
        return $this->pipelineRepository->storePipelines($data);
    }
    public function updatePipelines(Pipeline $pipeline, array $input): Pipeline
    {

        return $this->pipelineRepository->updatePipelines($pipeline, $input);
    }

    public function destroyPipelines(array $ids, bool $force = false): Collection
    {
        $leads = $this->pipelineRepository->getPipelineByIds($ids);
        foreach ($leads as $lead) {
            $this->pipelineRepository->destroyPipelines($lead, $force);
        }
        
        return $leads;
    }
}
