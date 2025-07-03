<?php

namespace App\Services\Dashboard;

use App\Models\Invoice;
use App\Repositories\Dashboard\Invoice\InvoiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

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

    public function store(array $data): Invoice
    {
        return $this->repository->store($data);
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

    public function sendInvoice($id): Invoice
    {
        $invoice = $this->repository->show($id);
        
        $invoice->update([
            'status' => 'sent',
            'sent_at' => now()
        ]);

        return $invoice;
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
}
