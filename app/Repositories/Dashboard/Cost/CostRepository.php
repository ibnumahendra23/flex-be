<?php

namespace App\Repositories\Dashboard\Cost;

use App\Models\Cost;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class CostRepository implements CostRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Cost::where('company_id', $mainCompany->id)->with('project')
        ->filter($filters)
        ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function store(array $data): Cost
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        
        if (!$mainCompany) {
            throw new \Exception('User does not have a main company.');
        }
        
        $data['company_id'] = $mainCompany->id;
        
        $cost = Cost::create($data);

        return $cost;
    }

    public function show(Cost $data): Cost
    {
        return $data->load('project');
    }

    public function getByIds(array $ids): Collection
    {
        return Cost::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroy(Cost $cost, bool $force = false): Cost
    {

        if ($force && $cost->trashed()) {
            $cost->forceDelete();
        } else {
            $cost->delete();
        }

        return $cost;
    }

}
