<?php

namespace App\Repositories\Dashboard\Pipeline;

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

}
