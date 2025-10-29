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
     * agreement overview
     */
    public function overviewAgreement(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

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
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        // Total bulan lalu
        $previousTotal = Agreement::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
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
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->count();

            $previousCount = Agreement::query()
                ->where('company_id', $company->id)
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

    /**
     * total profit for this month
     */
    public function totalProfit(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // --- TOTAL TURNOVER ---
        $currentTotal = Invoice::query()
            ->where('company_id', $company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        $previousTotal = Invoice::query()
            ->where('company_id', $company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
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

    /**
     * total quote for this month
     */
    public function totalQuote(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // --- Total quotation value bulan ini ---
        $currentTotal = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        $previousTotal = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total_amount');

        $growthTotal = $previousTotal > 0
            ? (($currentTotal - $previousTotal) / $previousTotal) * 100
            : 0;

        // --- Acceptance ratio ---
        $currentAccepted = Quote::query()
            ->where('company_id', $company->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $currentAll = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $previousAccepted = Quote::query()
            ->where('company_id', $company->id)
            ->where('status', 'accepted')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $previousAll = Quote::query()
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        $currentRatio = $currentAll > 0 ? ($currentAccepted / $currentAll) * 100 : 0;
        $previousRatio = $previousAll > 0 ? ($previousAccepted / $previousAll) * 100 : 0;

        $growthRatio = $previousRatio > 0
            ? ($currentRatio - $previousRatio)
            : 0;

        // --- Grafik harian ---
        $daily = Quote::query()
            ->where('company_id', $company->id)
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

    /**
     * customer reviews
     */
    public function customerReviews(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        $leadsReviews = Lead::query()
            ->where('company_id', $company->id)
            ->whereHas('reviews', function ($query) {
                $query->where('status', 'reviewed');
            })
            ->get()
            ->map(function ($lead) {
                $reviews = $lead->reviews->where('status', 'reviewed');
                $averageRating = $reviews->avg('stars');
                $totalReview = $reviews->count();
                return [
                    'source' => $lead->source,
                    'average_rating' => $averageRating,
                    'total_review' => $totalReview,
                ];
            });

        $res = [
            'average_rating' => $leadsReviews->avg('average_rating'),
            'sources' => $leadsReviews,
        ];

        return ResponseHelper::success(
            $res,
            ModuleLangHelper::get($this->moduleName, 'customer_review')
        );
    }


    public function bestSellingService(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // Total per produk bulan ini
        $currentData = Invoice::query()
            ->select('invoice_items.product_id', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.company_id', $company->id)
            ->whereBetween('invoices.created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('invoice_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Total per produk bulan lalu
        $previousData = Invoice::query()
            ->select('invoice_items.product_id', DB::raw('SUM(invoice_items.quantity) as total_sold'))
            ->join('invoice_items', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.company_id', $company->id)
            ->whereBetween('invoices.created_at', [$startOfLastMonth, $endOfLastMonth])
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
    public function conversionRate(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        // Bulan ini
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Bulan lalu
        $startOfLastMonth = now()->subMonth()->startOfMonth();
        $endOfLastMonth   = now()->subMonth()->endOfMonth();

        // ==== NEW LEADS ====
        $currentTotal = Lead::where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $previousTotal = Lead::where('company_id', $company->id)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        // ==== APPOINTMENT ====

        // ==== QUOTE SENT ====
        $currentQuoteSent = Quote::where('company_id', $company->id)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $previousQuoteSent = Quote::where('company_id', $company->id)
            ->where('status', 'sent')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        // ==== SATISFIED CUSTOMER ====

        // Hitung growth helper
        $growth = function ($current, $previous) {
            return $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : 0;
        };

        // Funnel data
        $statusData = [
            [
                'label'      => 'New leads',
                'percentage' => $currentTotal > 0 ? 100 : 0,
                'leads'      => $currentTotal,
                'growth'     => $growth($currentTotal, $previousTotal),
            ],
            [
                'label'      => 'Quote sent',
                'percentage' => $currentTotal > 0 ? round(($currentQuoteSent / $currentTotal) * 100, 1) : 0,
                'leads'      => $currentQuoteSent,
                'growth'     => $growth($currentQuoteSent, $previousQuoteSent),
            ],
        ];

        // Conversion rate
        $conversionRate = $currentTotal > 0 ? round(($currentQuoteSent / $currentTotal) * 100, 1) : 0;
        $conversionGrowth = $growth($conversionRate, $previousQuoteSent > 0 ? round(($previousQuoteSent / $previousTotal) * 100, 1) : 0);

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

    public function reviews(): JsonResponse
    {
        $auth = Auth::user();
        $company = $auth->mainCompany();

        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Ambil lead yang punya review bulan ini
        $leadsReviews = Lead::query()
            ->where('company_id', $company->id)
            ->whereHas('reviews', function ($query) use ($startOfMonth, $endOfMonth) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$startOfMonth, $endOfMonth]);
            })
            ->with(['reviews' => function ($query) use ($startOfMonth, $endOfMonth) {
                $query->where('status', 'reviewed')
                    ->whereBetween('reviewed_at', [$startOfMonth, $endOfMonth]);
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
