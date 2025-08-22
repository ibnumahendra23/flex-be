<?php

namespace App\Repositories\Dashboard\Admin;

use App\Helpers\FileHelper;
use App\Models\Agreement;
use App\Models\Company;
use App\Models\Package;
use App\Models\Subscription;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminRepository implements AdminRepositoryInterface
{
    public function listMembers(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        
        $query = Company::query()
        ->with('users', 'package_items.package')
        ->filter($filters)
        ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listSubscriptions(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Subscription::query()
        ->with('company', 'items');
        // ->filter($filters)
        // ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listPackage(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Package::query()
        ->with('package_items');
        // ->filter($filters)
        // ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

}
