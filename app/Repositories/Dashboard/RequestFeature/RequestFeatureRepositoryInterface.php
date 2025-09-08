<?php

namespace App\Repositories\Dashboard\RequestFeature;

use App\Models\Agreement;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface RequestFeatureRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator;
    
}
