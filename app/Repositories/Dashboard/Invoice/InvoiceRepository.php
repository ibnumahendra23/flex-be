<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Enums\InvoiceStatusEnum;
use App\Helpers\FileHelper;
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
            ->with(['address', 'project', 'items', 'lead'])
            ->filter($filters)
            ->search($search)
            ->where('company_id', $mainCompany->id);

            if (!empty($sorts)) {
                $query->sorts($sorts);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            return $query->paginate($perPage);
    }

    public function show($id): Invoice
    {
        return Invoice::with(['company', 'project', 'items.product', 'lead'])->findOrFail($id);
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

        // create quote attachments
        if (request()->hasFile('attachments')) {
            foreach (request()->file('attachments') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'invoice',
                    'company',
                    null
                );

                $invoice->invoiceAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
            }
        }

        return $invoice->load(['address', 'project', 'items', 'lead', 'invoiceAttachments']);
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

        // update invoice attachments
        $allAttachments = $data['urls'] ?? [];
        if (!empty($data['attachments']) && request()->hasFile('attachments')) {
            
            $user = auth()->user();
            $mainCompany = $user->mainCompany();
            foreach (request()->file('attachments') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'invoice',
                    'company',
                    null
                );

                $invoice->invoiceAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
                $allAttachments[] = $attachmentData['url'];
            }
        }
        // delete invoice attachments
        $existingAttachmentUrl = $invoice->invoiceAttachments->pluck('url')->toArray();
        $attachmentTodelete = array_diff($existingAttachmentUrl, $allAttachments);
        $invoice->invoiceAttachments()->whereIn('url', $attachmentTodelete)->delete();

        

        return $invoice->fresh(['address', 'project', 'items', 'leads', 'invoiceAttachments']);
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

    public function summary(): array
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        $invoice = Invoice::where('company_id', $mainCompany->id);

        $total = (clone $invoice)->sum('total_amount');
        $paid = (clone $invoice)->where('status', InvoiceStatusEnum::PAID->value)->sum('total_amount');
        $open = (clone $invoice)->where('status', InvoiceStatusEnum::SENT->value)
        ->orWhere('status', InvoiceStatusEnum::EXPIRED->value)->sum('total_amount');
        
        return [
            'total_amount' => $total,
            'total_paid' => $paid,
            'total_open' => $open,
        ];
    }
}
