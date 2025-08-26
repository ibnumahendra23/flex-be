<?php

namespace App\Repositories\Dashboard\Admin;

use App\Helpers\FileHelper;
use App\Models\Agreement;
use App\Models\Company;
use App\Models\Feature;
use App\Models\FeaturePackage;
use App\Models\Package;
use App\Models\Subscription;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class AdminRepository implements AdminRepositoryInterface
{
    // ================================== Member ==================================\\
    public function listMembers(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        
        $query = Company::query()
        ->with('users', 'package_items.package')
        ->whereHas('package_items', function ($q) {
            return $q->where('is_active', true);
        })
        ->filter($filters)
        ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function statusMember(Company $company, array $request): Company
    {
        $company->update(['status' => $request['status']]);

        return $company;
    }

    public function memberAddPeriode(Company $company, array $request): Collection
    {
        $subscription = Subscription::where('company_id', $company->id)->where('type', 'default')->first();
        $subscription->trial_ends_at = Carbon::parse($subscription->trial_ends_at)->addMonths((int)$request['month']);
        $subscription->save();
        return $company->subscriptions;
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
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Package::query()
        ->with('package_items');

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function listPackageFeatures(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);

        $query = Feature::query()
            ->with('packages')
            ->filter($filters);

        return $query->paginate($perPage);
    }

    public function listPackageFeaturesCategory(): array
    {

        $query = Feature::select('category')->distinct()->get()->toArray();

        return $query;
    }

    public function updateFeatureStatus($request): FeaturePackage
    {
        $featurePackage = FeaturePackage::firstOrCreate([
            'feature_id' => $request['feature_id'],
            'package_id' => $request['package_id'],
        ]);

        if ($request['active'] == false) {
            $featurePackage->delete();
        }

        return $featurePackage;
    }

}
