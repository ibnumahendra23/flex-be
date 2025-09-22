<?php

namespace App\Services\Dashboard;

use App\Models\RequestFeature;
use App\Models\RequestFeatureComment;
use App\Repositories\Dashboard\Staff\StaffRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class StaffService
{

    public function __construct(
        protected StaffRepositoryInterface $repository
    ) {}

    public function listRequestFeatures($request): LengthAwarePaginator
    {
        return $this->repository->listRequestFeatures($request);
    }

    public function showRequestFeature($requestFeature): RequestFeature
    {
        return $this->repository->getRequestFeatureByIds([$requestFeature->id])->first();
    }

    public function storeRequestFeature($data): RequestFeature
    {
        return $this->repository->storeRequestFeature($data);
    }

    public function updateRequestFeature(RequestFeature $requestFeature, $input): RequestFeature
    {
        return $this->repository->updateRequestFeature($requestFeature, $input);
    }

    public function reactionRequestFeature($requestFeature, $input): RequestFeature
    {
        return $this->repository->reactionRequestFeature($requestFeature, $input);
    }

    public function destroyRequestFeature(array $ids, bool $force = false): Collection
    {
        $leads = $this->repository->getRequestFeatureByIds($ids);
        foreach ($leads as $lead) {
            $this->repository->destroyRequestFeature($lead, $force);
        }
        return $leads;
    }

    public function listRequestFeatureComments($requestFeature, $request): LengthAwarePaginator
    {
        return $this->repository->listRequestFeatureComments($requestFeature, $request);
    }
    public function storeRequestFeatureComments($requestFeature, $request): RequestFeatureComment
    {
        return $this->repository->storeRequestFeatureComments($requestFeature, $request);
    }

}
