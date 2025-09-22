<?php

namespace App\Services\Dashboard;

use App\Exceptions\TranslatableException;
use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Models\PipelineNote;
use App\Repositories\Dashboard\Pipeline\PipelineRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PipelineService
{

    public function __construct(
        protected PipelineRepositoryInterface $repository
    ) {}

    public function listPipelineCard($request): LengthAwarePaginator
    {
        return $this->repository->listPipelineCard($request);
    }

    public function storePipelineCard(array $data): PipelineCard
    {
        return $this->repository->storePipelineCard($data);
    }

    public function updatePipelineCard(PipelineCard $pipelineCard, array $input): PipelineCard
    {

        return $this->repository->updatePipelineCard($pipelineCard, $input);
    }

    public function destroyPipelineCard(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getPipelineCardByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyPipelineCard($lead, $force);
        }
        
        return $leads;
    }

    //=================================== Pipeline ================================\\
    public function listPipelines(PipelineCard $data, $request): LengthAwarePaginator
    {
        return $this->repository->listPipelines($data, $request);
    }
    public function showPipelines(Pipeline $data): Pipeline
    {
        return $this->repository->showPipelines($data);
    }
    public function storePipelines(array $data): Pipeline
    {
        return $this->repository->storePipelines($data);
    }
    public function updatePipelines(Pipeline $pipeline, array $input): Pipeline
    {
        return $this->repository->updatePipelines($pipeline, $input);
    }

    public function destroyPipelines(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getPipelineByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyPipelines($lead, $force);
        }
        
        return $leads;
    }

    //=================================== Pipeline Note ================================\\
    public function listNotesPipelines(Pipeline $data, $request): LengthAwarePaginator
    {
        return $this->repository->listNotesPipelines($data, $request);
    }
    public function storeNotesPipelines(Pipeline $data, array $input): PipelineNote
    {
        return $this->repository->storeNotesPipelines($data, $input);
    }
    public function destroyNotesPipelines(Pipeline $data, array $ids, bool $force = false): Collection
    {
        $pipelineIsExist = $this->showPipelines($data);
        if (!$pipelineIsExist) {
            throw new TranslatableException(
                404,
                'api.ERROR.PIPELINE.NOT_FOUND',
                'api.ERROR.PIPELINE.NOT_FOUND'
            );
        }
        $leads = $this->repository->getPipelineNoteByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyNotesPipelines($lead, $force);
        }
        
        return $leads;
    }

    //=================================== Pipeline Document ================================\\
    public function listDocumentsPipelines(Pipeline $data, $request): LengthAwarePaginator
    {
        return $this->repository->listDocumentsPipelines($data, $request);
    }
    public function storeDocumentsPipelines(Pipeline $data, array $input): Collection
    {
        return $this->repository->storeDocumentsPipelines($data, $input);
    }
    public function destroyDocumentsPipelines(Pipeline $data, array $ids, bool $force = false): Collection
    {
        $pipelineIsExist = $this->showPipelines($data);
        if (!$pipelineIsExist) {
            throw new TranslatableException(
                404,
                'api.ERROR.PIPELINE.NOT_FOUND',
                'api.ERROR.PIPELINE.NOT_FOUND'
            );
        }
        $leads = $this->repository->getPipelineDocumentByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyDocumentsPipelines($lead, $force);
        }
        
        return $leads;
    }
}
