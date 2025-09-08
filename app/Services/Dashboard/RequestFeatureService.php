<?php

namespace App\Services\Dashboard;


use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class RequestFeatureService
{

    public function __construct(
        protected RequestFeatureRepositoryInterface $repository
    ) {}

}
