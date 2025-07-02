<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function index($request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        $query = Invoice::query()
            ->with(['address', 'project', 'items', 'leads'])
            ->filter($filters)
            // ->search($search)
            // ->when($search, function ($query) use ($search) {
            //     $query->where(function ($q) use ($search) {
            //         $q->where('title', 'like', "%{$search}%")
            //             ->orWhere('invoice_number', 'like', "%{$search}%")
            //             ->orWhere('description', 'like', "%{$search}%");
            //     });
            // })
            // ->when($status, function ($query) use ($status) {
            //     $query->where('status', $status);
            // })
            ->where('company_id', $mainCompany->id);
            // ->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_dir', 'desc'))
            if (!empty($sorts)) {
                $query->sorts($sorts);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            return $query->paginate($perPage);
    }

    public function show($id): Invoice
    {
        return Invoice::with(['company', 'project', 'items'])->findOrFail($id);
    }

    public function store(array $data): Invoice
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        $invoice = Invoice::create($data);

        if (isset($data['items'])) {
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }
        }

        $invoice->save();

        if (!empty($data['address'])) {
            $invoice->address()->create([
                'street' => $data['address']['street'],
                'postal_code' => $data['address']['postal_code'],
                'house_number' => $data['address']['house_number'],
                'house_number_addition' => $data['address']['house_number_addition'] ?? null,
                'city' => $data['address']['city'],
                'province' => $data['address']['province'] ?? null,
            ]);
        }

        if (!empty($data['leads'])) {
            foreach ($data['leads'] as $value) {
                $invoice->leads()->create([
                    'lead_id' => $value
                ]);
            };
        }

        return $invoice->load(['address', 'project', 'items', 'leads']);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        $invoice->update($data);

        // update leads
        if (!empty($data['leads'])) {
            $existingLeadIds = $invoice->leads()->pluck('lead_id')->toArray();
            $userTodelete = array_diff($existingLeadIds, $data['leads']);
            if (!empty($userTodelete)) {
                $invoice->leads()->whereIn('lead_id', $userTodelete)->delete();
            }
            foreach ($data['leads'] as $leadIds) {
                if (!in_array($leadIds, $existingLeadIds)) {
                    $invoice->leads()->create(['lead_id' => $leadIds]);
                }
            }
        }

        // update address
        if (!empty($data['address'])) {
            $invoice->address()->update($data['address']);
        }

        if (isset($data['items'])) {
            // Get existing item IDs
            $existingItemIds = $invoice->items()->pluck('id')->toArray();
            $updatedItemIds = [];

            foreach ($data['items'] as $itemData) {
                if (!empty($itemData['id'])) {
                    // Update existing item
                    $item = $invoice->items()->find($itemData['id']);
                    if ($item) {
                        $item->update($itemData);
                        $updatedItemIds[] = $item->id;
                    }
                } else {
                    // Create new item
                    $newItem = $invoice->items()->create($itemData);
                    $updatedItemIds[] = $newItem->id;
                }
            }

            // Delete items not in the update request
            $itemsToDelete = array_diff($existingItemIds, $updatedItemIds);
            if (!empty($itemsToDelete)) {
                $invoice->items()->whereIn('id', $itemsToDelete)->delete();
            }
        }

        

        return $invoice->fresh(['address', 'project', 'items', 'leads']);
    }

    public function getByIds(array $ids): Collection
    {
        return Invoice::withTrashed()
        ->whereIn('id', $ids)
        ->get();
    }

    public function destroy(Invoice $invoice, bool $force = false): Invoice
    {

        if ($force && $invoice->trashed()) {
            $invoice->forceDelete();
        } else {
            $invoice->delete();
        }

        return $invoice;
    }
}
