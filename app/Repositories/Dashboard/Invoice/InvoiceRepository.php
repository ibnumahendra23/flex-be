<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function index($request): LengthAwarePaginator
    {
        $search = $request->search;
        $status = $request->status;

        return Invoice::query()
            ->with(['company', 'project', 'items'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('invoice_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
            ->paginate($request->input('per_page', 15));
    }

    public function show($id): Invoice
    {
        return Invoice::with(['company', 'project', 'items'])->findOrFail($id);
    }

    public function store(array $data): Invoice
    {
        $invoice = Invoice::create([
            ...$data,
            'user_id' => auth()->id(),
            'invoice_number' => (new Invoice())->generateInvoiceNumber(),
        ]);

        if (isset($data['items'])) {
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }
        }

        $invoice->calculateTotals();
        $invoice->save();

        return $invoice->load(['company', 'project', 'items']);
    }

    public function update($id, array $data): Invoice
    {
        $invoice = $this->show($id);
        $invoice->update($data);

        if (isset($data['items'])) {
            $invoice->items()->delete();
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }
        }

        $invoice->calculateTotals();
        $invoice->save();

        return $invoice->load(['company', 'project', 'items']);
    }

    public function destroy($id): Invoice
    {
        $invoice = $this->show($id);
        $invoice->delete();
        return $invoice;
    }
}
