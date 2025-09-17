<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadReview;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function index($request): LengthAwarePaginator;
    public function show($id): Invoice;
    public function store(array $data): Invoice;
    public function update(Invoice $invoice, array $data): Invoice;
    public function getByIds(array $ids): Collection;
    public function destroy(Invoice $invoice, bool $force = false): Invoice;
    public function summary(): array;
    public function sendInvoice(Invoice $data, array $input): Invoice;
    public function portalInvoice(string $lead, string $invoice): Invoice;
    public function createStripeInvoice(Invoice $data): Invoice;

    public function portalInvoiceStatus(string $lead, string $invoice, array $input): Invoice;
    public function listPortalInvoice(Lead $lead, Request $request): LengthAwarePaginator;

    public function portalReview($lead_id, $review_id, $request): LeadReview;
    public function createInvoiceFromAi($responseFromAi, $request): Invoice;
}
