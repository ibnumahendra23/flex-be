<?php

namespace App\Repositories\Dashboard\Company;


use App\DTOs\Dashboard\CompanyDTO;
use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyRepository implements CompanyRepositoryInterface
{
    // public function getAll()
    // {
    //     return Company::all();
    // }

    public function index($request): LengthAwarePaginator
    {
        $search = $request->search;
        $dateRange = $request->input('date', []);
        $searchDecimal = str_replace(',', '.', $search);

        return Company::query()
            ->with('users', 'teams', 'address')
            ->when($search, function ($query) use ($search, $searchDecimal) {
                $query->where(function ($q) use ($search, $searchDecimal) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    // ->orWhere('phone_number', 'like', "%{$search}%")
                    // ->orWhere('job_title', 'like', "%{$search}%")
                    // ->orWhere('hourly_rate', 'like', "%{$searchDecimal}%")
                    // ->orWhere('daily_rate', 'like', "%{$searchDecimal}%");
                });
            })
            // ->when(isset($dateRange['start_date']), function ($query) use ($dateRange) {
            //     $startDate = Carbon::parse($dateRange['start_date'])->startOfDay()->format('Y-m-d');
            //     $query->where(function ($q) use ($startDate) {
            //         $q->whereDate('start_date', '=', $startDate)
            //             ->orWhereDate('created_at', '=', $startDate);
            //     });
            // })
            ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
            ->paginate($request->input('per_page', 10));
    }

    // public function find($id): ?Company
    // {
    //     return Company::find($id);
    // }

    public function show($id): Company
    {
        return Company::findOrFail($id);
    }

    public function store(CompanyDTO $dto): Company
    {
        return Company::create($dto->toArray());
    }

    public function update($id, CompanyDTO $dto): Company
    {
        $data = $this->show($id);
        $data->update($dto->toArray());
        return $data;
    }

    public function destroy($id): Company
    {
        $data = $this->show($id);
        $data->delete();
        return $data;
    }
}
