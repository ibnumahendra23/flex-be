<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ModuleLangHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Quote;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected string $moduleName = 'overview';

    /**
     * Resolve the current and previous date range based on the provided period.
     *
     * @return array{0:\Carbon\CarbonInterface,1:\Carbon\CarbonInterface,2:\Carbon\CarbonInterface,3:\Carbon\CarbonInterface,4:string}
     */
    protected function resolvePeriodRange(Request $request): array
    {
        $period = strtolower($request->query('period', 'month'));
        if ($period === 'today') {
            $period = 'day';
        }

        $now = now();

        switch ($period) {
            case 'day':
                $currentStart = $now->copy()->startOfDay();
                $currentEnd = $now->copy()->endOfDay();
                $previousStart = $now->copy()->subDay()->startOfDay();
                $previousEnd = $now->copy()->subDay()->endOfDay();
                break;
            case 'week':
                $currentStart = $now->copy()->startOfWeek();
                $currentEnd = $now->copy()->endOfWeek();
                $previousStart = $now->copy()->subWeek()->startOfWeek();
                $previousEnd = $now->copy()->subWeek()->endOfWeek();
                break;
            case 'quarter':
                $currentStart = $now->copy()->startOfQuarter();
                $currentEnd = $now->copy()->endOfQuarter();
                $previousStart = $now->copy()->subQuarter()->startOfQuarter();
                $previousEnd = $now->copy()->subQuarter()->endOfQuarter();
                break;
            case 'year':
                $currentStart = $now->copy()->startOfYear();
                $currentEnd = $now->copy()->endOfYear();
                $previousStart = $now->copy()->subYear()->startOfYear();
                $previousEnd = $now->copy()->subYear()->endOfYear();
                break;
            default:
                $period = 'month';
                $currentStart = $now->copy()->startOfMonth();
                $currentEnd = $now->copy()->endOfMonth();
                $previousStart = $now->copy()->subMonth()->startOfMonth();
                $previousEnd = $now->copy()->subMonth()->endOfMonth();
                break;
        }

        return [$currentStart, $currentEnd, $previousStart, $previousEnd, $period];
    }

    /**
     * agreement overview
     */
    public function overviewAgreement(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd, $previousStart, $previousEnd] = $this->resolvePeriodRange($request);

        // Semua status yang ingin ditrack
        $statuses = ['signed',  'concept', 'expired'];

        // Total bulan ini
        $currentTotal = Agreement::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();

        // Total bulan lalu
        $previousTotal = Agreement::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->count();

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // Breakdown per status
        $statusData = [];
        foreach ($statuses as $status) {
            $currentCount = Agreement::query()
                ->where('company_id', $company->id)
                ->where('status', $status)
                ->whereBetween('created_at', [$currentStart, $currentEnd])
                ->count();

            $previousCount = Agreement::query()
                ->where('company_id', $company->id)
                ->where('status', $status)
                ->whereBetween('created_at', [$previousStart, $previousEnd])
                ->count();

            $growth = $previousCount > 0
                ? (($currentCount - $previousCount) / $previousCount) * 100
                : 0;

            $statusData[$status] = [
                'count'  => $currentCount,
                'growth' => round($growth, 1)
            ];
        }

        $res = [
            'total_agreement' => [
                'count'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            'status' => $statusData,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'agreement')
        );
    }

    /**
     * total profit for this month
     */
    public function totalProfit(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd, $previousStart, $previousEnd] = $this->resolvePeriodRange($request);

        // --- TOTAL TURNOVER ---
        $currentTotal = Invoice::query()
            ->where('company_id', $company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->sum('total_amount');

        $previousTotal = Invoice::query()
            ->where('company_id', $company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->sum('total_amount');

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // --- CORPORATE SALES (opsional filter by type = corporate) ---
        // $currentCorporate = Invoice::query()
        //     ->where('company_id', $company->id)
        //     ->where('status', 'paid')
        //     ->where('type', 'corporate')
        //     ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        //     ->sum('total_amount');

        // $previousCorporate = Invoice::query()
        //     ->where('company_id', $company->id)
        //     ->where('status', 'paid')
        //     ->where('type', 'corporate')
        //     ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
        //     ->sum('total_amount');

        // $growthCorporate = $previousCorporate > 0 
        //     ? (($currentCorporate - $previousCorporate) / $previousCorporate) * 100 
        //     : 0;

        // --- TURNOVER PER DAY (untuk chart) ---
        $daily = Invoice::query()
            ->where('company_id', $company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'label' => $item->date,
                'value' => (float) $item->total,
            ])
            ->values()
            ->toArray();

        // Response data
        $res = [
            'total_turnover' => [
                'value'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            // 'corporate_sales' => [
            //     'value'  => $currentCorporate,
            //     'growth' => round($growthCorporate, 1)
            // ],
            'turnover_this_month' => $daily,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'total_profit')
        );
    }

    /**
     * total quote for this month
     */
    public function totalQuote(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd, $previousStart, $previousEnd] = $this->resolvePeriodRange($request);

        // --- Total quotation value bulan ini ---
        $currentTotal = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->sum('total_amount');

        $previousTotal = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->sum('total_amount');

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // --- Acceptance ratio ---
        $currentAccepted = Quote::query()
            ->where('company_id', $company->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();

        $currentAll = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();

        $previousAccepted = Quote::query()
            ->where('company_id', $company->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->count();

        $previousAll = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->count();

        $currentRatio = $currentAll > 0 ? ($currentAccepted / $currentAll) * 100 : 0;
        $previousRatio = $previousAll > 0 ? ($previousAccepted / $previousAll) * 100 : 0;

        $growthRatio = $previousRatio > 0
            ? ($currentRatio - $previousRatio)
            : 0;

        // --- Grafik harian ---
        $daily = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'label' => $item->date,
                'value' => (float) $item->total,
            ])
            ->values()
            ->toArray();

        // Response data
        $res = [
            'quotation_value' => [
                'value'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            'acceptance_ratio' => [
                'value'  => round($currentRatio, 1),
                'growth' => round($growthRatio, 1)
            ],
            'quotes_this_month' => $daily,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'total_quote')
        );
    }

    /**
     * customer reviews
     */
    public function customerReviews(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd] = $this->resolvePeriodRange($request);

        $leadsReviews = Lead::query()
            ->where('company_id', $company->id)
            ->whereHas('reviews', function ($query) use ($currentStart, $currentEnd) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$currentStart, $currentEnd]);
            })
            ->with(['reviews' => function ($query) use ($currentStart, $currentEnd) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$currentStart, $currentEnd]);
            }])
            ->get()
            ->map(function ($lead) {
                $reviews = $lead->reviews;
                $averageRating = $reviews->avg('stars');
                $totalReview = $reviews->count();
                return [
                    'source' => $lead->source,
                    'average_rating' => $averageRating !== null ? round($averageRating, 1) : null,
                    'total_review' => $totalReview,
                ];
            });

        $averageRating = $leadsReviews->count() > 0
            ? round($leadsReviews->avg('average_rating'), 1)
            : null;

        $res = [
            'average_rating' => $averageRating,
            'sources' => $leadsReviews->values(),
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'customer_review')
        );
    }


    public function bestSellingService(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd, $previousStart, $previousEnd] = $this->resolvePeriodRange($request);

        // Total per produk bulan ini
        $currentData = Invoice::query()
            ->select('invoice_items.product_id', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.company_id', $company->id)
            ->whereBetween('invoices.created_at', [$currentStart, $currentEnd])
            ->groupBy('invoice_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Total per produk bulan lalu
        $previousData = Invoice::query()
            ->select('invoice_items.product_id', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.company_id', $company->id)
            ->whereBetween('invoices.created_at', [$previousStart, $previousEnd])
            ->groupBy('invoice_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Gabungkan hasil
        $res = $currentData->map(function ($row, $productId) use ($previousData) {
            $current  = (int) $row->total_sold;
            $previous = (int) ($previousData[$productId]->total_sold ?? 0);
            $growth   = $current - $previous;

            return [
                'product_id'   => $productId,
                'total_sold'   => $current,
                'previous_sold' => $previous,
                'growth'       => $growth, // bisa positif/negatif
            ];
        })->values();

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'best_selling_services')
        );
    }

    /**
     * conversion rate
     */
    public function conversionRate(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd, $previousStart, $previousEnd] = $this->resolvePeriodRange($request);

        // ==== NEW LEADS ====
        $currentTotal = Lead::where('company_id', $company->id)
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();

        $previousTotal = Lead::where('company_id', $company->id)
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->count();

        // ==== APPOINTMENT ====

        // ==== QUOTE SENT ====
        $currentQuoteSent = Quote::where('company_id', $company->id)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();

        $previousQuoteSent = Quote::where('company_id', $company->id)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$previousStart, $previousEnd])
            ->count();

        // ==== SATISFIED CUSTOMER ====

        // Hitung growth helper
        $growth = function ($current, $previous) {
            return $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : 0;
        };

        // Funnel data
        $currentQuoteRatio = $currentTotal > 0 ? round(($currentQuoteSent / $currentTotal) * 100, 1) : 0;
        $previousQuoteRatio = $previousTotal > 0 ? round(($previousQuoteSent / $previousTotal) * 100, 1) : 0;

        $statusData = [
            [
                'label'      => 'New leads',
                'percentage' => $currentTotal > 0 ? 100 : 0,
                'leads'      => $currentTotal,
                'growth'     => $growth($currentTotal, $previousTotal),
            ],
            [
                'label'      => 'Quote sent',
                'percentage' => $currentQuoteRatio,
                'leads'      => $currentQuoteSent,
                'growth'     => $growth($currentQuoteSent, $previousQuoteSent),
            ],
        ];

        // Conversion rate
        $conversionRate = $currentQuoteRatio;
        $conversionGrowth = $growth($conversionRate, $previousQuoteRatio);

        // Response
        $res = [
            'conversion_rate' => [
                'value'  => $conversionRate,
                'growth' => $conversionGrowth,
            ],
            'funnel' => $statusData,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'conversion_rate')
        );
    }

    public function reviews(Request $request): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        [$currentStart, $currentEnd] = $this->resolvePeriodRange($request);

        // Ambil lead yang punya review bulan ini
        $leadsReviews = Lead::query()
            ->where('company_id', $company->id)
            ->whereHas('reviews', function ($query) use ($currentStart, $currentEnd) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$currentStart, $currentEnd]);
            })
            ->with(['reviews' => function ($query) use ($currentStart, $currentEnd) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$currentStart, $currentEnd]);
            }])
            ->get();

        $result = $leadsReviews->map(function ($lead) {
            return [
                'lead_id' => $lead->id,
                'source'  => $lead->source,
                'reviews' => $lead->reviews->map(function ($review) {
                    return [
                        'review_id'   => $review->id,
                        'stars'       => $review->stars,
                        'review'     => $review->review,
                        'reviewed_at' => $review->reviewed_at,
                    ];
                }),
            ];
        });

        return ResponseHelper::success(
            $result,
            ModuleLangHelper::get($this->moduleName, 'customer_review')
        );
    }

    public function upcomingAppointment(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        $today = now()->startOfDay();
        $next7Days = now()->addDays(7)->endOfDay();

        // Ambil appointment dalam 7 hari ke depan
        $appointments = Appointment::query()
            ->where('company_id', $company->id)
            ->whereBetween('date', [$today, $next7Days])
            ->with('team', 'time') // Hanya ambil field tertentu dari lead
            ->orderBy('date', 'asc')
            ->get();

        return ResponseHelper::success(
            $appointments,
            ModuleLangHelper::get($this->moduleName, 'upcoming_appointment')
        );
    }

    // ========================= Employee Dashboard ========================= \\
    public function employeeOverviewAgreement(): JsonResponse
    {
        $auth = Auth::user();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // Semua status yang ingin ditrack
        $statuses = ['signed',  'concept', 'expired'];

        // Total bulan ini
        $currentTotal = Agreement::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        // Total bulan lalu
        $previousTotal = Agreement::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // Breakdown per status
        $statusData = [];
        foreach ($statuses as $status) {
            $currentCount = Agreement::query()
                ->where('created_by', $auth->id)
                ->where('status', $status)
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->count();

            $previousCount = Agreement::query()
                ->where('created_by', $auth->id)
                ->where('status', $status)
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();

            $growth = $previousCount > 0
                ? (($currentCount - $previousCount) / $previousCount) * 100
                : 0;

            $statusData[$status] = [
                'count'  => $currentCount,
                'growth' => round($growth, 1)
            ];
        }

        $res = [
            'total_agreement' => [
                'count'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            'status' => $statusData,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'agreement')
        );
    }

    public function employeeTotalProfit(): JsonResponse
    {
        $auth = Auth::user();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // --- TOTAL TURNOVER ---
        $currentTotal = Invoice::query()
            ->where('created_by', $auth->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        $previousTotal = Invoice::query()
            ->where('created_by', $auth->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total_amount');

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // --- TURNOVER PER DAY (untuk chart) ---
        $daily = Invoice::query()
            ->where('created_by', $auth->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('DAY(created_at) as day, SUM(total_amount) as total')
            ->groupByRaw('DAY(created_at)')
            ->orderByRaw('DAY(created_at) asc')
            ->get()
            ->map(fn($item) => [
                'label' => (int) $item->day,
                'value' => (float) $item->total,
            ])
            ->toArray();

        // Response data
        $res = [
            'total_turnover' => [
                'value'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            // 'corporate_sales' => [
            //     'value'  => $currentCorporate,
            //     'growth' => round($growthCorporate, 1)
            // ],
            'turnover_this_month' => $daily,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'total_profit')
        );
    }

    public function employeeTotalQuote(): JsonResponse
    {
        $auth = Auth::user();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // --- Total quotation value bulan ini ---
        $currentTotal = Quote::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        $previousTotal = Quote::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total_amount');

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // --- Acceptance ratio ---
        $currentAccepted = Quote::query()
            ->where('created_by', $auth->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $currentAll = Quote::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $previousAccepted = Quote::query()
            ->where('created_by', $auth->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $previousAll = Quote::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $currentRatio = $currentAll > 0 ? ($currentAccepted / $currentAll) * 100 : 0;
        $previousRatio = $previousAll > 0 ? ($previousAccepted / $previousAll) * 100 : 0;

        $growthRatio = $previousRatio > 0
            ? ($currentRatio - $previousRatio)
            : 0;

        // --- Grafik harian ---
        $daily = Quote::query()
            ->where('created_by', $auth->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('DAY(created_at) as day, SUM(total_amount) as total')
            ->groupByRaw('DAY(created_at)')
            ->orderByRaw('DAY(created_at) asc')
            ->get()
            ->map(fn($item) => [
                'label' => (int) $item->day,
                'value' => (float) $item->total,
            ])
            ->toArray();

        // Response data
        $res = [
            'quotation_value' => [
                'value'  => $currentTotal,
                'growth' => round($growthTotal, 1)
            ],
            'acceptance_ratio' => [
                'value'  => round($currentRatio, 1),
                'growth' => round($growthRatio, 1)
            ],
            'quotes_this_month' => $daily,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'total_quote')
        );
    }

    public function employeeUpcomingAppointment(): JsonResponse
    {
        $auth = Auth::user();

        $today = now()->startOfDay();
        $next7Days = now()->addDays(7)->endOfDay();

        // Ambil appointment dalam 7 hari ke depan
        $appointments = Appointment::query()
            ->where('created_by', $auth->id)
            ->whereBetween('date', [$today, $next7Days])
            ->with('team', 'time') // Hanya ambil field tertentu dari lead
            ->orderBy('date', 'asc')
            ->get();

        return ResponseHelper::success(
            $appointments,
            ModuleLangHelper::get($this->moduleName, 'upcoming_appointment')
        );
    }
}
