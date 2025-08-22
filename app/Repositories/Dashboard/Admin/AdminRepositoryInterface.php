<?php

namespace App\Repositories\Dashboard\Admin;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

interface AdminRepositoryInterface
{
    public function listMembers(Request $request): LengthAwarePaginator;
    public function listSubscriptions(Request $request): LengthAwarePaginator;
    public function listPackage(Request $request): LengthAwarePaginator;
}
