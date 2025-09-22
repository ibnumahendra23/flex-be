<?php

namespace App\Services\Dashboard;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadReview;
use App\Repositories\Dashboard\Invoice\InvoiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class InvoiceService
{
    protected $repository;

    public function __construct(InvoiceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index($request): LengthAwarePaginator
    {
        return $this->repository->index($request);
    }

    public function show($id): Invoice
    {
        return $this->repository->show($id);
    }

    public function createStripeInvoice($id): Invoice
    {
        return $this->repository->createStripeInvoice($id);
    }

    public function store(array $data): Invoice
    {
        return $this->repository->store($data);
    }

    public function createInvoiceFromAi($responseFromAi, $request): Invoice
    {
        return $this->repository->createInvoiceFromAi($responseFromAi, $request);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        return $this->repository->update($invoice, $data);
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $invoices = $this->repository->getByIds($ids);
        foreach ($invoices as $invoice) {
            $this->repository->destroy($invoice, $force);
        }

        return $invoices;
    }

    public function sendInvoice(Invoice $data, array $input): Invoice
    {
        return $this->repository->sendInvoice($data, $input);
    }

    public function updateStatus($id, string $status): Invoice
    {
        $invoice = $this->repository->show($id);

        $updateData = ['status' => $status];

        if ($status === 'paid') {
            $updateData['paid_at'] = now();
        }

        $invoice->update($updateData);

        return $invoice;
    }

    public function summary(): array
    {
        return $this->repository->summary();
    }

    public function portalInvoice(string $lead, string $invoice): Invoice
    {
        return $this->repository->portalInvoice($lead, $invoice);
    }

    public function portalInvoiceStatus(string $lead, string $invoice, array $input): Invoice
    {
        return $this->repository->portalInvoiceStatus($lead, $invoice, $input);
    }

    public function listPortalInvoice(Lead $lead, $request): LengthAwarePaginator
    {
        return $this->repository->listPortalInvoice($lead, $request);
    }

    public function portalReview($lead_id, $review_id, $request): LeadReview
    {
        return $this->repository->portalReview($lead_id, $review_id, $request);
    }
}
