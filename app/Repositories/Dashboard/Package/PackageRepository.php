<?php

namespace App\Repositories\Dashboard\Package;

use App\Models\Package;
use Illuminate\Pagination\LengthAwarePaginator;

class PackageRepository implements PackageRepositoryInterface
{
    public function index($request): LengthAwarePaginator
    {
        $search = $request->search;
        $dateRange = $request->input('date', []);
        $searchDecimal = str_replace(',', '.', $search);

        return Package::query()
            ->with('package_items', 'features')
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

    public function show($id): Package
    {
        return Package::with('package_items')->findOrFail($id);
    }
}
