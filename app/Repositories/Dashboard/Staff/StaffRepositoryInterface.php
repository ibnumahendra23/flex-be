<?php

namespace App\Repositories\Dashboard\Staff;

use App\Models\Agreement;
use App\Models\Lead;
use App\Models\RequestFeature;
use App\Models\RequestFeatureComment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface StaffRepositoryInterface
{
    public function listRequestFeatures(Request $request): LengthAwarePaginator;
    public function getRequestFeatureByIds(array $ids): Collection;
    public function destroyRequestFeature(RequestFeature $requestFeature, bool $force = false): RequestFeature;
    public function storeRequestFeature(array $data): RequestFeature;
    public function updateRequestFeature(RequestFeature $requestFeature, $input): RequestFeature;
    public function reactionRequestFeature($requestFeature, $input): RequestFeature;

    public function listRequestFeatureComments($requestFeature, $request): LengthAwarePaginator;
    public function storeRequestFeatureComments($requestFeature, $input): RequestFeatureComment;
    
}
