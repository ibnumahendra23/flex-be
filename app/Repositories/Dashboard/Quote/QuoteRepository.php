<?php

namespace App\Repositories\Dashboard\Quote;

use App\Models\Quote;
use App\Models\Invoice;
use App\Enums\QuoteStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Mail\Quote\QuotationSend;
use App\Models\Lead;
use App\Models\Pipeline;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\File as HttpFile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QuoteRepository implements QuoteRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $query = Quote::with(['leads', 'quoteItems', 'quoteLeads', 'quoteAddresses'])
            ->filter($filters)
            ->search($search, $lead)
            ->where('company_id', $mainCompany->id);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function show(Quote $quote): Quote
    {
        $result = $quote->load(['leads', 'quoteItems.product', 'quoteLeads', 'quoteAddresses']);
        return $result;
    }

    public function store(array $data): Quote
    {
        // dd($data['items']);
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            throw new \Exception('User does not have a main company.');
        }

        $data['company_id'] = $mainCompany->id;
        $data['created_by'] = $user->id;
        $quote = Quote::create($data);

        // create quote leads
        if (!empty($data['leads'])) {
            foreach ($data['leads'] as $value) {
                $quote->quoteLeads()->create([
                    'lead_id' => $value
                ]);
            }
        }

        // create quote address
        if (!empty($data['address'])) {
            $quote->quoteAddresses()->create($data['address']);
        }

        if (!empty($data['items'])) {
            foreach ($data['items'] as $item) {
                $quote->quoteItems()->create($item);
            }
        }

        // create quote attachments
        if (request()->hasFile('attachments')) {
            foreach (request()->file('attachments') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'quotes',
                    'company',
                    null
                );

                $quote->quoteAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
            }
        }

        $quote->activities()->create([
            'type' => 'quote',
            'lead_id' => $data['leads'][0]
        ]);

        return $quote->load(['leads', 'quoteItems', 'quoteLeads', 'quoteAddresses', 'quoteAttachments']);
    }

    public function update(Quote $quote, array $data): Quote
    {
        $quote->update($data);

        if ($data['status'] == QuoteStatusEnum::ACCEPTED->value || $data['status'] == QuoteStatusEnum::REJECTED->value) {
            $oldpipeline = Pipeline::where('moduleable_id', $quote->id)->first();
            $oldpipeline->on_deleted_at = now()->addDay(+1);
            $oldpipeline->save();
        }

        // update leads
        if (!empty($data['leads'])) {
            $existingLeadIds = $quote->quoteLeads->pluck('lead_id')->toArray();
            $userTodelete = array_diff($existingLeadIds, $data['leads']);
            if (!empty($userTodelete)) {
                $quote->quoteLeads()->whereIn('lead_id', $userTodelete)->delete();
            }
            foreach ($data['leads'] as $leadIds) {
                if (!in_array($leadIds, $existingLeadIds)) {
                    $quote->quoteLeads()->create(['lead_id' => $leadIds]);
                }
            }
        }

        // update quote address
        if (!empty($data['address'])) {
            $quote->quoteAddresses()->update($data['address']);
        }

        if (isset($data['items'])) {
            // Get existing item IDs
            $existingItemIds = $quote->quoteItems->pluck('id')->toArray();
            $updatedItemIds = [];

            foreach ($data['items'] as $itemData) {
                if (!empty($itemData['id'])) {
                    // Update existing item
                    $item = $quote->quoteItems()->find($itemData['id']);
                    if ($item) {
                        $item->update($itemData);
                        $updatedItemIds[] = $item->id;
                    }
                } else {
                    // Create new item
                    $newItem = $quote->quoteItems()->create($itemData);
                    $updatedItemIds[] = $newItem->id;
                }
            }

            // Delete items not in the update request
            $itemsToDelete = array_diff($existingItemIds, $updatedItemIds);
            if (!empty($itemsToDelete)) {
                $quote->quoteItems()->whereIn('id', $itemsToDelete)->delete();
            }
        }

        // update quote attachments
        $allAttachments = $data['urls'] ?? [];
        if (!empty($data['attachments']) && request()->hasFile('attachments')) {

            $user = auth()->user();
            $mainCompany = $user->mainCompany();
            foreach (request()->file('attachments') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'quotes',
                    'company',
                    null
                );

                $quote->quoteAttachments()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $attachmentData['url'],
                    'path' => $attachmentData['path']
                ]);
                $allAttachments[] = $attachmentData['url'];
            }
        }
        // delete quote attachments
        $existingAttachmentUrl = $quote->quoteAttachments->pluck('url', 'path')->toArray();
        $attachmentTodelete = array_diff($existingAttachmentUrl, $allAttachments);
        FileHelper::deleteMultipleFiles(array_keys($attachmentTodelete));
        $quote->quoteAttachments()->whereIn('url', array_values($attachmentTodelete))->delete();

        // Recalculate quote totals
        $quote->calculateTotals();

        return $quote->fresh(['leads', 'quoteItems', 'quoteLeads', 'quoteAddresses', 'quoteAttachments']);
    }

    public function destroy(Quote $quote, bool $force = false): Quote
    {

        if ($force && $quote->trashed()) {
            $quote->forceDelete();
        } else {
            $quote->delete();
        }

        return $quote;
    }

    public function send(Quote $data, array $input): Quote
    {
        $data->send();

        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $data = $data->load('company.latest_address', 'leads.address', 'quoteItems.product');

        if ($data->pdf_url !== null && $data->sent_at !== null) {
            foreach ($input['emails'] as $to) {
                Mail::to($to)->queue(new QuotationSend($data->id, $data->pdf_url, $mainCompany, $input)); // Kirim link S3 & path file lokal
            }
            return $data;
        }

        // 1. Generate the PDF
        $pdf = Pdf::loadView('pdf.quotation', ['content' => $data->toArray()]);

        // create folder tmp on storage
        $path = storage_path('app/tmp');
        if (!File::isDirectory($path)) { // Check if the directory already exists
            File::makeDirectory($path, 0777, true, true); // Create the directory recursively with permissions
        }

        // 2. Simpan PDF ke temporary file lokal untuk diupload oleh FileHelper
        $pdfFileName = $this->formatPdfFileName('Quotation', $data->quote_number ?? null, (string) $data->id);
        $tmpFileName = Str::uuid()->toString() . '-' . $pdfFileName;
        $pdfTempFilePath = storage_path('app/tmp/' . $tmpFileName);
        file_put_contents($pdfTempFilePath, $pdf->download());

        // 3. Buat objek UploadedFile dari file sementara lokal
        $uploadedFile = new UploadedFile(
            $pdfTempFilePath,
            $pdfFileName,
            'application/pdf'
        );

        // 4. Upload file ke S3 menggunakan FileHelper::uploadFile
        $attachmentData = FileHelper::uploadFile(
            $uploadedFile, // Sekarang menggunakan objek UploadedFile yang benar
            $mainCompany->id,
            'quotations',
            'company',
            null
        );

        // Pastikan $attachmentData berisi URL publik dari file di S3
        // Asumsi: $attachmentData['url'] atau $attachmentData->url adalah link ke S3
        $attachmentLink = $attachmentData['url'] ?? null; // Sesuaikan jika strukturnya berbeda

        $data->update([
            'pdf_url' => $attachmentLink,
        ]);

        // 5. Kirim email untuk setiap penerima
        foreach ($input['emails'] as $to) {
            Mail::to($to)->queue(new QuotationSend($data->id, $attachmentLink, $mainCompany, $input)); // Kirim link S3 & path file lokal
        }

        // 6. Hapus temporary file setelah selesai diupload dan dikirim
        unlink($pdfTempFilePath);

        return $data->fresh(['lead', 'quoteItems']);
    }

    public function updateStatus(Quote $quote, QuoteStatusEnum $status): Quote
    {

        switch ($status) {
            case QuoteStatusEnum::ACCEPTED:
                $quote->accept();
                break;
            case QuoteStatusEnum::REJECTED:
                $quote->reject();
                break;
            case QuoteStatusEnum::REVISED:
                $quote->markAsRevised();
                break;
            case QuoteStatusEnum::EXPIRED:
                $quote->markAsExpired();
                break;
            default:
                $quote->update(['status' => $status]);
        }

        return $quote->fresh(['lead', 'quoteItems']);
    }

    public function convertToInvoice(string $id): Invoice
    {
        $quote = $this->show($id);
        return $quote->convertToInvoice();
    }

    public function byStatus(QuoteStatusEnum $status): Collection
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            return collect();
        }

        return Quote::with(['lead', 'quoteItems'])
            ->where('company_id', $mainCompany->id)
            ->where('status', $status->value)
            ->get();
    }

    public function expired(): Collection
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            return collect();
        }

        return Quote::with(['lead', 'quoteItems'])
            ->where('company_id', $mainCompany->id)
            ->expired()
            ->get();
    }

    public function search(string $query): Collection
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            return collect();
        }

        return Quote::with(['lead', 'quoteItems'])
            ->where('company_id', $mainCompany->id)
            ->where(function ($q) use ($query) {
                $q->where('quote_number', 'like', "%{$query}%")
                    ->orWhere('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhereHas('lead', function ($leadQuery) use ($query) {
                        $leadQuery->where('name', 'like', "%{$query}%")
                            ->orWhere('email', 'like', "%{$query}%");
                    });
            })
            ->get();
    }

    public function statistics(): array
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany) {
            return [
                'counts' => [
                    'total' => 0,
                    'draft' => 0,
                    'sent' => 0,
                    'accepted' => 0,
                    'rejected' => 0,
                    'expired' => 0,
                    'converted' => 0,
                ],
                'values' => [
                    'total' => 0,
                    'accepted' => 0,
                ],
                'conversion_rate' => 0,
            ];
        }

        $companyId = $mainCompany->id;

        $total = Quote::where('company_id', $companyId)->count();
        $draft = Quote::where('company_id', $companyId)->byStatus(QuoteStatusEnum::DRAFT)->count();
        $sent = Quote::where('company_id', $companyId)->byStatus(QuoteStatusEnum::SENT)->count();
        $accepted = Quote::where('company_id', $companyId)->byStatus(QuoteStatusEnum::ACCEPTED)->count();
        $rejected = Quote::where('company_id', $companyId)->byStatus(QuoteStatusEnum::REJECTED)->count();
        $expired = Quote::where('company_id', $companyId)->expired()->count();
        $converted = Quote::where('company_id', $companyId)->byStatus(QuoteStatusEnum::CONVERTED)->count();

        $totalValue = Quote::where('company_id', $companyId)->sum('total_amount');
        $acceptedValue = Quote::where('company_id', $companyId)
            ->byStatus(QuoteStatusEnum::ACCEPTED)
            ->sum('total_amount');

        $conversionRate = $sent > 0 ? round(($accepted / $sent) * 100, 2) : 0;

        return [
            'counts' => [
                'total' => $total,
                'draft' => $draft,
                'sent' => $sent,
                'accepted' => $accepted,
                'rejected' => $rejected,
                'expired' => $expired,
                'converted' => $converted,
            ],
            'values' => [
                'total' => $totalValue,
                'accepted' => $acceptedValue,
            ],
            'conversion_rate' => $conversionRate,
        ];
    }

    public function markExpired(): int
    {
        $expiredQuotes = Quote::where('valid_until', '<', now()->format('Y-m-d'))
            ->whereNotIn('status', [
                QuoteStatusEnum::ACCEPTED->value,
                QuoteStatusEnum::CONVERTED->value,
                QuoteStatusEnum::EXPIRED->value
            ])
            ->get();

        foreach ($expiredQuotes as $quote) {
            $quote->markAsExpired();
        }

        return $expiredQuotes->count();
    }

    /**
     * Check if a quote belongs to the current user's company
     */
    private function validateQuoteAccess(Quote $quote): void
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        if (!$mainCompany || $quote->company_id !== $mainCompany->id) {
            throw new \Exception('Unauthorized access to quote.');
        }
    }

    public function getByIds(array $ids): Collection
    {
        return Quote::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function portalQuote(string $lead, string $quote): Quote
    {
        $query = Quote::where('id', $quote)
            ->with(['leads.address', 'quoteItems.product', 'quoteLeads', 'quoteAddresses', 'company.latest_address'])
            ->whereHas('quoteLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();
        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        return $query;
    }

    public function portalQuoteStatus(string $lead, string $quote, array $input): Quote
    {
        $query = Quote::where('id', $quote)
            ->whereHas('quoteLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();

        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        if ($input['status'] === QuoteStatusEnum::ACCEPTED->value) {
            $query->accept();
            $attachmentData = FileHelper::uploadFile(
                $input['customer_signature'],
                'lead',
                'quotes',
                'portal',
                null
            );
            $query->customer_signature = $attachmentData['url'];
            $query->save();
        } else {
            $query->reject();
            $query->reject_reason = $input['reject_reason'];
            $query->save();
        }

        return $query;
    }

    public function portalQuoteRevision(string $lead, string $quote, array $input): Quote
    {
        $query = Quote::where('id', $quote)
            ->whereHas('quoteLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();

        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }
        $query->revise();
        $quote = $query->quoteRevisions()->create([
            'note' => $input['revision_note']
        ]);

        return $query;
    }

    public function listPortalQuote(Lead $lead, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = Quote::with(['leads', 'quoteItems', 'quoteLeads', 'quoteAddresses'])
            ->whereHas('quoteLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead->id);
            });

        return $query->paginate($perPage);
    }

    protected function formatPdfFileName(string $prefix, ?string $number, string $fallback): string
    {
        $raw = $number ?: $fallback;
        $sanitized = (string) Str::of($raw)
            ->ascii()
            ->replace([' ', '_'], '-')
            ->replaceMatches('/[^A-Za-z0-9\-]/', '')
            ->replaceMatches('/-+/', '-')
            ->trim('-');

        if ($sanitized === '') {
            $sanitized = $fallback;
        }

        return sprintf('%s-%s.pdf', $prefix, $sanitized);
    }
}
