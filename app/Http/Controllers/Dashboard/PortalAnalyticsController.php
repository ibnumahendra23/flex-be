<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\AgreementStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\QuoteStatusEnum;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Quote;
use Illuminate\Http\JsonResponse;

class PortalAnalyticsController extends Controller
{
    /**
     * Return lightweight analytics for a customer's portal dashboard.
     */
    public function __invoke(Lead $lead_id): JsonResponse
    {
        $invoiceQuery = Invoice::whereHas('leads', function ($q) use ($lead_id) {
            $q->where('lead_id', $lead_id->id);
        })->whereNotIn('status', ['draft', 'concept']);

        $agreementQuery = Agreement::whereHas('agreementLeads', function ($q) use ($lead_id) {
            $q->where('lead_id', $lead_id->id);
        })->whereNotIn('status', ['draft', 'concept']);

        $quoteQuery = Quote::whereHas('quoteLeads', function ($q) use ($lead_id) {
            $q->where('lead_id', $lead_id->id);
        })->whereNotIn('status', ['draft', 'concept']);

        $analytics = [
            'invoices' => [
                'total' => (clone $invoiceQuery)->count(),
                'accepted' => (clone $invoiceQuery)->where('status', InvoiceStatusEnum::ACCEPTED->value)->count(),
                'rejected' => (clone $invoiceQuery)->where('status', InvoiceStatusEnum::REJECTED->value)->count(),
                'paid' => (clone $invoiceQuery)->where('status', InvoiceStatusEnum::PAID->value)->count(),
                'total_amount' => (float) (clone $invoiceQuery)->sum('total_amount'),
                'paid_amount' => (float) (clone $invoiceQuery)->where('status', InvoiceStatusEnum::PAID->value)->sum('total_amount'),
            ],
            'work_agreements' => [
                'total' => (clone $agreementQuery)->count(),
                'accepted' => (clone $agreementQuery)->where('status', AgreementStatusEnum::ACCEPTED->value)->count(),
                'rejected' => (clone $agreementQuery)->where('status', AgreementStatusEnum::REJECTED->value)->count(),
                'signed' => (clone $agreementQuery)->where('status', AgreementStatusEnum::SIGNED->value)->count(),
                'total_amount' => (float) (clone $agreementQuery)->sum('total_amount'),
            ],
            'quotations' => [
                'total' => (clone $quoteQuery)->count(),
                'accepted' => (clone $quoteQuery)->where('status', QuoteStatusEnum::ACCEPTED->value)->count(),
                'rejected' => (clone $quoteQuery)->where('status', QuoteStatusEnum::REJECTED->value)->count(),
                'revised' => (clone $quoteQuery)->where('status', QuoteStatusEnum::REVISED->value)->count(),
                'total_amount' => (float) (clone $quoteQuery)->sum('total_amount'),
            ],
        ];

        return ResponseHelper::success($analytics, 'Portal analytics fetched successfully.');
    }
}
