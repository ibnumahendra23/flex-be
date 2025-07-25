<?php

namespace App\Repositories\Dashboard\Pipeline;

use App\Models\Pipeline;
use App\Models\PipelineCard;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PipelineRepository implements PipelineRepositoryInterface
{
    public function listPipelineCard(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = PipelineCard::where('company_id', $mainCompany->id);

        return $query->paginate($perPage);
    }

    public function storePipelineCard(array $data): PipelineCard
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        return DB::transaction(function () use ($data) {
            return PipelineCard::create($data);
        });
        
    }

    public function getPipelineCardByIds(array $ids): Collection
    {
        return PipelineCard::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroyPipelineCard(PipelineCard $pipelineCard, bool $force = false): PipelineCard
    {
        if ($force && $pipelineCard->trashed()) {
            $pipelineCard->forceDelete();
        } else {
            $pipelineCard->delete();
        }

        return $pipelineCard;
    }

    public function updatePipelineCard(PipelineCard $pipelineCard, array $input): PipelineCard
    {
        return DB::transaction(function () use ($pipelineCard, $input) {
            $pipelineCard->update($input);

            return $pipelineCard;
        });
    }

    //=================================== Pipeline ================================\\
    public function listPipelines(PipelineCard $data, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Pipeline::where('company_id', $mainCompany->id)
        ->where('pipeline_card_id', $data->id)->with('lead.address');

        return $query->paginate($perPage);
    }

    public function storePipelines(array $data): Pipeline
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        return DB::transaction(function () use ($data) {
            return Pipeline::create($data);
        });   
    }
    public function getPipelineByIds(array $ids): Collection
    {
        return Pipeline::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroyPipelines(Pipeline $pipeline, bool $force = false): Pipeline
    {
        if ($force && $pipeline->trashed()) {
            $pipeline->forceDelete();
        } else {
            $pipeline->delete();
        }

        return $pipeline;
    }

    public function updatePipelines(Pipeline $pipeline, array $input): Pipeline
    {
        return DB::transaction(function () use ($pipeline, $input) {
            $pipeline->update($input);

            return $pipeline;
        });
    }
}
