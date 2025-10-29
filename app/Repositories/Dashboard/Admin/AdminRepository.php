<?php

namespace App\Repositories\Dashboard\Admin;

use App\Helpers\FileHelper;
use App\Models\Agreement;
use App\Models\CommunityGroup;
use App\Models\Company;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Feature;
use App\Models\FeaturePackage;
use App\Models\Package;
use App\Models\Partner;
use App\Models\Subscription;
use App\Models\Support;
use Auth;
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
        $subscription->trial_ends_at = Carbon::parse($subscription->trial_ends_at)->addDay((int)$request['month'] * 30);
        $subscription->free_period = (int)$request['month'];
        $subscription->free_period_at = Carbon::now();
        $subscription->save();
        return $company->subscriptions;
    }

    public function listSubscriptions(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $sorts   = (array) $request->input('sorts', []);
        $search  = $request->input('search');
        $filters = (array) $request->input('filters', []);

        $query = Subscription::query()
            ->search($search)
            ->filter($filters)
            ->with('company.users', 'package_items.package');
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
        $sorts   = (array) $request->input('sorts', []);

        $query = Package::query()
            ->with(['package_items', 'features' => function ($q) {
                $q->orderBy('id', 'asc'); // Mengurutkan features berdasarkan id secara ascending
            }]);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function updatePackage($request): Package
    {
        foreach ($request['packages'] as $packageData) {
            $package = Package::findOrFail($packageData['package_id']);

            foreach ($packageData['items'] as $itemData) {
                $packageItem = $package->package_items()->where('id', $itemData['item_id'])->first();

                if ($packageItem) {
                    $packageItem->update([
                        'unit_amount' => $itemData['data']['unit_amount'] ?? null,
                        'trial_period' => $itemData['data']['trial_period'] ?? null,
                        'discount_amount' => $itemData['data']['discount_amount'] ?? null,
                        'discount_valid_at' => $itemData['data']['discount_valid_at'] ?? null,
                    ]);
                }
            }
        }

        return $package->load('package_items');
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

    // ================================== FAQ ==================================\\
    public function listFaqCategory(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = FaqCategory::query();

        return $query->paginate($perPage);
    }

    public function storeFaqCategory($request): FaqCategory
    {
        $category = FaqCategory::create([
            'name' => $request['name'],
        ]);

        return $category;
    }

    public function updateFaqCategory(FaqCategory $data, $request): FaqCategory
    {
        $data->update([
            'name' => $request['name'],
        ]);

        return $data;
    }
    public function getFaqCategoryByIds(array $ids): Collection
    {
        return FaqCategory::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyFaqCategory(FaqCategory $categories, bool $force = false): FaqCategory
    {
        if ($force && $categories->trashed()) {
            $categories->forceDelete();
        } else {
            $categories->delete();
        }

        return $categories;
    }



    public function listFaq(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Faq::query()->search($search)->filter($filters)->with('category');

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function showFaq(Faq $data): Faq
    {
        return $data->load('category');
    }

    public function storeFaq(Request $request): Faq
    {
        $file = request()->file('attachment');
        $name = null;
        $url = null;
        $path = null;
        if ($file) {
            $attachment = FileHelper::uploadFile(
                $file,
                'admin',
                'faq',
                'admin',
                null
            );

            $name = $file->getClientOriginalName();
            $url = $attachment['url'];
            $path = $attachment['path'];
        }
        $faq = new Faq;
        $faq->category_id = $request['category_id'];
        $faq->question = $request['question'];
        $faq->answer = $request['answer'] ?? null;
        $faq->status = $request['status'];
        $faq->type = $request['type'];

        $faq->name = $name;
        $faq->url = $url;
        $faq->path = $path;
        $faq->save();

        return $faq;
    }

    public function updateFaq(Faq $data, Request $request): Faq
    {
        $file = request()->file('attachment');
        if ($file) {
            $attachment = FileHelper::uploadFile(
                $file,
                'admin',
                'faq',
                'admin',
                $data->path
            );
        }

        $data->category_id = $request['category_id'] ? $request['category_id'] : $data->category_id;
        $data->question = $request['question'] ? $request['question'] : $data->question;
        $data->answer = $request['answer'] ? $request['answer'] : $data->answer;
        $data->status = $request['status'] ? $request['status'] : $data->status;
        $data->type = $request['type'] ? $request['type'] : $data->type;

        $data->name = $file ? $file->getClientOriginalName() : $data->name;
        $data->url = $file  ? $attachment['url'] : $data->url;
        $data->path = $file ? $attachment['path'] : $data->path;
        $data->save();

        return $data;
    }
    public function getFaqByIds(array $ids): Collection
    {
        return Faq::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyFaq(Faq $categories, bool $force = false): Faq
    {
        if ($force && $categories->trashed()) {
            $categories->forceDelete();
        } else {
            $categories->delete();
        }

        return $categories;
    }

    // ================================== Overview ==================================\\
    public function overviewMember(): array
    {
        $subscription = Subscription::query();
        $company = Company::query();

        // Total Members
        $total_member = (clone $company)->count();
        $member_thisMonth = (clone $company)->where('created_at', '>=', Carbon::now()->startOfMonth())->count();

        // Active Subscriptions
        $active_subscriptions = (clone $subscription)->whereIn('stripe_status', ['active', 'trialing'])->count();
        $percentage_active_subscriptions = $total_member == 0 ? 0 : ($active_subscriptions / $total_member) * 100;

        // Blocked Accounts
        $blocked_accounts = (clone $company)->whereNotIn('status', ['inactive', 'suspended'])->count();
        $pencentage_blocked = $total_member == 0 ? 0 : ($blocked_accounts / $total_member) * 100;

        // Free Periods
        $total_free_period = (clone $subscription)->whereNotNull('free_period')->count();
        $active_free_period = (clone $subscription)->whereNotNull('free_period')
            ->whereBetween('free_period_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->count();

        // Cancellations
        $canceled_subscriptions = (clone $subscription)->where('stripe_status', 'canceled')->count();
        $percantage_canceled_subscriptions = $total_member == 0 ? 0 : ($canceled_subscriptions / $total_member) * 100;

        // Monthly Profit
        $monthly_omset_now = (clone $subscription)
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->with('package_items')
            ->get()
            ->sum('package_items.unit_amount');

        $monthly_omset_last = (clone $subscription)
            ->whereBetween('created_at', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->with('package_items')
            ->get()
            ->sum('package_items.unit_amount');

        return [
            [
                'name' => 'total_member',
                'total' => $total_member,
                'value' => $member_thisMonth,
            ],
            [
                'name' => 'active_subscriptions',
                'total' => $active_subscriptions,
                'value' => $percentage_active_subscriptions,
            ],
            [
                'name' => 'blocked_accounts',
                'total' => $blocked_accounts,
                'value' => $pencentage_blocked,
            ],
            [
                'name' => 'monthly_turnover',
                'total' => $monthly_omset_now,
                'value' => $monthly_omset_now - $monthly_omset_last,
            ],
            [
                'name' => 'free_period',
                'total' => $total_free_period,
                'value' => $active_free_period,
            ],
            [
                'name' => 'cancellations',
                'total' => $canceled_subscriptions,
                'value' => $percantage_canceled_subscriptions,
            ],
        ];
    }

    public function overviewProfit(Request $request): array
    {
        $filter = $request->query('filter', 'weekly'); // default yearly
        $now = Carbon::now();

        switch ($filter) {
            case 'weekly':
                $data = $this->getWeeklyData($now);
                break;
            case 'monthly':
                $data = $this->getMonthlyData($now);
                break;
            case 'quarterly':
                $data = $this->getQuarterlyData($now);
                break;
            case 'year':
            default:
                $data = $this->getYearlyData($now);
                break;
        }

        return [
            'filter' => $filter,
            'data'   => $data
        ];
    }
    private function getWeeklyData(Carbon $date)
    {
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth   = $date->copy()->endOfMonth();

        return DB::table('subscriptions')
            ->join('subscription_items', 'subscriptions.id', '=', 'subscription_items.subscription_id')
            ->join('package_items', 'subscription_items.stripe_price', '=', 'package_items.stripe_price_id')
            ->select(
                DB::raw("FLOOR((DAY(subscriptions.created_at) - 1) / 7) + 1 as label"),
                DB::raw("SUM(package_items.unit_amount * subscription_items.quantity) as total")
            )
            ->whereBetween('subscriptions.created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    }
    private function getMonthlyData(Carbon $date)
    {
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth   = $date->copy()->endOfMonth();

        return DB::table('subscriptions')
            ->join('subscription_items', 'subscriptions.id', '=', 'subscription_items.subscription_id')
            ->join('package_items', 'subscription_items.stripe_price', '=', 'package_items.stripe_price_id')
            ->select(
                DB::raw("DATE_FORMAT(subscriptions.created_at, '%M') as label"), // Nama bulan
                DB::raw('SUM(package_items.unit_amount * subscription_items.quantity) as total')
            )
            ->whereBetween('subscriptions.created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    }

    private function getQuarterlyData(Carbon $date)
    {
        $startOfYear = $date->copy()->startOfYear();
        $endOfYear   = $date->copy()->endOfYear();

        return DB::table('subscriptions')
            ->join('subscription_items', 'subscriptions.id', '=', 'subscription_items.subscription_id')
            ->join('package_items', 'subscription_items.stripe_price', '=', 'package_items.stripe_price_id')
            ->select(
                DB::raw('QUARTER(subscriptions.created_at) as label'),
                DB::raw('SUM(package_items.unit_amount * subscription_items.quantity) as total')
            )
            ->whereBetween('subscriptions.created_at', [$startOfYear, $endOfYear])
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    }

    private function getYearlyData(Carbon $date)
    {
        return DB::table('subscriptions')
            ->join('subscription_items', 'subscriptions.id', '=', 'subscription_items.subscription_id')
            ->join('package_items', 'subscription_items.stripe_price', '=', 'package_items.stripe_price_id')
            ->select(
                DB::raw('YEAR(subscriptions.created_at) as label'),
                DB::raw('SUM(package_items.unit_amount * subscription_items.quantity) as total')
            )
            ->groupBy('label')
            ->orderBy('label')
            ->get();
    }

    // ================================== Partners ==================================\\
    public function listPartners(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $query = Partner::query()
            ->with('benefits')
            ->search($search)
            ->filter($filters);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }
    public function showPartners(Partner $data): Partner
    {
        return $data->load('benefits');
    }

    public function storePartners(Request $request): Partner
    {
        $file = request()->file('logo');
        if ($file) {
            $logo = FileHelper::uploadFile(
                $file,
                'partner',
                'logo',
                'admin',
                null
            );
        }
        $partner = new Partner;
        $partner->name = $request['name'];
        $partner->description = $request['description'] ?? null;
        $partner->url = $request['url'];
        $partner->status = $request['status'];
        $partner->website = $request['website'];
        $partner->phone = $request['phone'];
        $partner->url = $logo['url'] ?? null;
        $partner->path = $logo['path'] ?? null;
        $partner->save();

        $partner->benefits()->createMany($request['benefits']);

        return $partner->load('benefits');
    }

    public function updatePartners(Partner $partner, Request $request): Partner
    {
        $file = request()->file('logo');
        if ($file) {
            $logo = FileHelper::uploadFile(
                $file,
                'partner',
                'logo',
                'admin',
                $partner->path
            );
        }
        $partner->name = $request['name'] ? $request['name'] : $partner->name;
        $partner->description = $request['description'] ?? null;
        $partner->url = $request['url'] ? $request['url'] : $partner->url;
        $partner->status = $request['status'] ? $request['status'] : $partner->status;
        $partner->website = $request['website'] ? $request['website'] : $partner->website;
        $partner->phone = $request['phone'] ? $request['phone'] : $partner->phone;

        $partner->url = !empty($logo['url']) ? $logo['url'] : $partner->url;
        $partner->path = !empty($logo['path']) ? $logo['path'] : $partner->path;
        $partner->save();

        $partner->benefits()->delete();
        $partner->benefits()->createMany($request['benefits']);

        return $partner->load('benefits');
    }
    public function getPartnerByIds(array $ids): Collection
    {
        return Partner::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyPartners(Partner $partner, bool $force = false): Partner
    {
        if ($force && $partner->trashed()) {
            $partner->forceDelete();
        } else {
            $partner->delete();
        }

        return $partner;
    }

    // ================================== Support ==================================\\
    public function listTicket(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $company = $user->mainCompany();

        if ($company) {
            $query = Support::query()
                ->where('company_id', $company->id)
                ->with('company', 'user')
                ->search($search)
                ->filter($filters);
        } else {
            $query = Support::query()
                ->with('company', 'user')
                ->search($search)
                ->filter($filters);
        }

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }
    public function showTicket(Support $support): Support
    {
        return $support->load(['company', 'user']);
    }
    public function storeTicket(Request $request): Support
    {
        return DB::transaction(function () use ($request) {
            $user = Auth::user();
            $company = $user->mainCompany();

            $ticket = new Support([
                'company_id' => $company->id,
                'user_id'    => $user->id,
                'subject'    => $request->input('subject'),
                'status'     => $request->input('status', 'open'),
                'priority'   => $request->input('priority'),
                'category'   => $request->input('category'),
                'tags'       => $request->input('tags'),
            ]);

            $ticket->save();

            $ticket->messages()->create([
                'message'       => $request->input('message'),
                'user_id'     => $user->id,
            ]);

            return $ticket->load(['messages.user', 'company', 'user']);
        });
    }

    public function updateTicket(Support $support, $request): Support
    {
        $support->status = $request->input('status', $support->status);
        $support->priority = $request->input('priority', $support->priority);
        $support->category = $request->input('category', $support->category);
        $support->save();

        return $support;
    }


    public function getMessage(Support $support, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        return $support->messages()
            ->with('user')
            // ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function storeMessage(Support $support, array $request): Support
    {
        $user = Auth::user();

        $support->messages()->create([
            'message'       => $request['message'],
            'user_id'     => $user->id,
        ]);

        return $support->load(['messages.user']);
    }

    // ================================== Community ==================================\\
    public function listGroup(Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        // $search  = $request->input('search');
        // $filters = (array) $request->input('filters', []);
        // $sorts   = (array) $request->input('sorts', []);

        $query = CommunityGroup::query();

        // if (!empty($sorts)) {
        //     $query->sorts($sorts);
        // } else {
        $query->orderBy('created_at', 'desc');
        // }

        return $query->paginate($perPage);
    }
}
