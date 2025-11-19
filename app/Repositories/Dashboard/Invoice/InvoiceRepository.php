<?php

namespace App\Repositories\Dashboard\Invoice;

use App\Enums\InvoiceStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Mail\Invoice\InvoiceSend;
use App\Mail\Lead\LeadAfterReviewSend;
use App\Models\Company;
use App\Models\CompanyReputation;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadReview;
use App\Models\PipelineCard;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Checkout;
use Illuminate\Support\Str;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function index($request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = Auth::user();
        $mainCompany = $user->mainCompany();

        $query = Invoice::query()
            ->with(['address', 'project', 'items', 'lead'])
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

    public function show($id): Invoice
    {
        return Invoice::with(['company', 'project', 'items.product', 'lead'])->findOrFail($id);
    }

    public function createInvoiceFromAi($responseFromAi, $request): Invoice
    {
        $data = json_decode($responseFromAi, true);
        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;

        return DB::transaction(function () use ($data, $request, $mainCompany, &$invoice) {

            $invoice = Invoice::create($data);

            if (isset($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $invoice->items()->create($itemData);
                }
            }

            $invoice->save();

            if (!empty($request['leads'])) {
                $invoice->leads()->create([
                    'lead_id' => $request['leads']
                ]);
            }
            // create quote attachments
            $file = request()->file('attachments');
            if ($file) {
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

            $invoice->activities()->create([
                'type' => 'invoice',
                'lead_id' => $request['leads']
            ]);

            return $invoice->load(['items', 'lead', 'invoiceAttachments']);
        });
    }

    public function store(array $data): Invoice
    {
        $user = Auth::user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;
        $data['created_by'] = $user->id;

        $invoice = Invoice::create($data);

        if (isset($data['items'])) {
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }
        }

        if ($data['status'] != InvoiceStatusEnum::PAID->value && $data['status'] != InvoiceStatusEnum::ACCEPTED->value) {
            $invoice->pipelines()->create([
                'company_id' => $mainCompany->id,
                'pipeline_card_id' => PipelineCard::where('company_id', $mainCompany->id)->where('category', 'follow_up_invoice')->first()->id,
            ]);
        }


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

        $invoice->activities()->create([
            'type' => 'invoice',
            'lead_id' => $data['leads'][0]
        ]);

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
        $existingAttachmentUrl = $invoice->invoiceAttachments->pluck('url', 'path')->toArray();
        $attachmentTodelete = array_diff($existingAttachmentUrl, $allAttachments);
        FileHelper::deleteMultipleFiles(array_keys($attachmentTodelete));
        $invoice->invoiceAttachments()->whereIn('url', array_values($attachmentTodelete))->delete();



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

    public function createStripeInvoice(Invoice $data): Invoice
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();

        $dt = Carbon::parse($data['expiration_date'])->startOfDay();
        $dueDate = Carbon::now()->startOfDay()->diffInDays($dt);

        // create invoice to stripe
        $stripe = Cashier::stripe();

        //create cupon
        if ($data['discount_amount'] > 0) {
            if ($data['discount_type'] == "percentage") {
                $coupon = $stripe->coupons->create([
                    'duration' => 'once',
                    'percent_off' => $data['discount_amount'],
                ]);
            } else {
                $coupon = $stripe->coupons->create([
                    'duration' => 'once',
                    'amount_off' => $data['discount_amount'],
                ]);
            }
        }

        // buat draft invoice dulu
        if ($data['discount_amount'] > 0) {
            $invoice = $stripe->invoices->create([
                'customer' => $mainCompany->stripe_id,
                'auto_advance' => false,
                'collection_method' => 'send_invoice',
                'days_until_due' => $dueDate, // ambil dari expiration date
                'discounts' => [
                    ['coupon' => $coupon->id]
                ]
            ]);
        } else {
            $invoice = $stripe->invoices->create([
                'customer' => $mainCompany->stripe_id,
                'auto_advance' => false,
                'collection_method' => 'send_invoice',
                'days_until_due' => $dueDate, // ambil dari expiration date
            ]);
        }

        // tambahkan item ke invoice
        foreach ($data->items as $item) {
            $taxRate = $stripe->taxRates->create([
                'display_name' => 'BTW', // Nama yang akan terlihat di invoice
                'percentage'   => $item['vat_amount'],
                'inclusive'    => true, // Jika true, pajak sudah termasuk dalam harga
            ]);
            $taxRateId = $taxRate->id;
            $stripe->invoiceItems->create([
                'customer'    => $mainCompany->stripe_id,
                'invoice'     => $invoice->id,
                'unit_amount'  => (int) round($item['unit_price'] * 100), // harga per unit (cents)
                'quantity'     => (int) $item['quantity'],
                'currency'    => 'eur', // sesuaikan currency
                'description' => $item['title'] . ' - ( Tax ' . $item['vat_amount'] . '% )',
                'tax_rates'   => [$taxRateId],
            ]);
        }

        // finalisasi & kirim invoice
        $invoice = $stripe->invoices->finalizeInvoice($invoice->id, []);
        $stripe->invoices->sendInvoice($invoice->id, []);

        // update invoice id di invoice
        $data->update([
            'stripe_invoice_id' => $invoice->id,
            'hosted_invoice_url' => $invoice->hosted_invoice_url
        ]);

        return $data;
    }

    public function sendInvoice(Invoice $data, array $input): Invoice
    {
        $data->send();

        $user = auth()->user();
        $mainCompany = $user->mainCompany();

        $item = $data;

        if ($data->pdf_url !== null && $data->hosted_invoice_url !== null) {
            foreach ($input['emails'] as $to) {
                Mail::to($to)->queue(new InvoiceSend($data->id, $data->pdf_url, $mainCompany, $input, $data->hosted_invoice_url)); // Kirim link S3 & path file lokal
            }
            return $data;
        }

        $dt = Carbon::parse($data['expiration_date'])->startOfDay();
        $dueDate = Carbon::now()->startOfDay()->diffInDays($dt);
        // create invoice to stripe
        $stripe = Cashier::stripe();

        //create cupon
        if ($data['discount_amount'] > 0) {
            if ($data['discount_type'] == "percentage") {
                $coupon = $stripe->coupons->create([
                    'duration' => 'once',
                    'percent_off' => $data['discount_amount'],
                    'name' => 'Discount',
                ]);
            } else {
                $coupon = $stripe->coupons->create([
                    'duration' => 'once',
                    'amount_off' => $data['discount_amount'],
                    'name' => 'Discount',
                ]);
            }
        }

        // buat draft invoice dulu
        if ($data['discount_amount'] > 0) {
            $invoice = $stripe->invoices->create([
                'customer' => $mainCompany->stripe_id,
                'auto_advance' => false,
                'collection_method' => 'send_invoice',
                'days_until_due' => $dueDate, // ambil dari expiration date
                'discounts' => [
                    ['coupon' => $coupon->id]
                ],
                'number' => $data->invoice_number,
            ]);
        } else {
            $invoice = $stripe->invoices->create([
                'customer' => $mainCompany->stripe_id,
                'auto_advance' => false,
                'collection_method' => 'send_invoice',
                'days_until_due' => $dueDate, // ambil dari expiration date
                'number' => $data->invoice_number,
            ]);
        }

        // tambahkan item ke invoice
        foreach ($item->items as $item) {
            // $taxRate = $stripe->taxRates->create([
            //     'display_name' => 'BTW', // Nama yang akan terlihat di invoice
            //     'percentage'   => $item['vat_amount'],
            //     'inclusive'    => true, // Jika true, pajak sudah termasuk dalam harga
            // ]);
            // $taxRateId = $taxRate->id;
            $stripe->invoiceItems->create([
                'customer'    => $mainCompany->stripe_id,
                'invoice'     => $invoice->id,
                'unit_amount'  => (int) ($item['unit_price'] * 100) + (($item['unit_price'] * 100) * $item['vat_amount'] / 100), // harga per unit (cents)
                'quantity'     => (int) $item['quantity'],
                'currency'    => 'eur', // sesuaikan currency
                'description' => $item['title'] . ' - ( Tax ' . $item['vat_amount'] . '% )',
                // 'tax_rates'   => [$taxRateId],
            ]);
        }

        // finalisasi & kirim invoice
        $invoice = $stripe->invoices->finalizeInvoice($invoice->id, []);
        $stripe->invoices->sendInvoice($invoice->id, []);


        // 1. Generate the PDF
        $data = $data->load('company', 'items.product', 'lead.address');
        $pdf = Pdf::loadView('pdf.invoice', ['content' => $data->toArray()]);

        // create folder tmp on storage
        $path = storage_path('app/tmp');
        if (!File::isDirectory($path)) { // Check if the directory already exists
            File::makeDirectory($path, 0777, true, true); // Create the directory recursively with permissions
        }

        // 2. Simpan PDF ke temporary file lokal untuk diupload oleh FileHelper
        $pdfFileName = $this->formatPdfFileName('Invoice', $data->invoice_number ?? null, (string) $data->id);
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
            'invoices',
            'company',
            null
        );

        // Pastikan $attachmentData berisi URL publik dari file di S3
        // Asumsi: $attachmentData['url'] atau $attachmentData->url adalah link ke S3
        $attachmentLink = $attachmentData['url'] ?? null; // Sesuaikan jika strukturnya berbeda

        // update invoice id di invoice
        $data->update([
            'stripe_invoice_id' => $invoice->id,
            'hosted_invoice_url' => $invoice->hosted_invoice_url,
            'pdf_url' => $attachmentLink,
        ]);

        // 5. Kirim email untuk setiap penerima
        foreach ($input['emails'] as $to) {
            Mail::to($to)->queue(new InvoiceSend($data->id, $attachmentLink, $mainCompany, $input, $invoice->hosted_invoice_url)); // Kirim link S3 & path file lokal
        }

        // 6. Hapus temporary file setelah selesai diupload dan dikirim
        unlink($pdfTempFilePath);

        return $data->fresh(['lead', 'items']);
    }

    public function portalInvoice(string $lead, string $invoice): Invoice
    {
        $query = Invoice::where('id', $invoice)
            ->with(['company', 'project', 'items.product', 'lead', 'invoiceAttachments'])
            ->whereHas('leads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();
        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        return $query;
    }

    public function portalInvoiceStatus(string $lead, string $invoice, array $input): Invoice
    {
        $query = Invoice::where('id', $invoice)
            ->whereHas('leads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();

        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        if ($input['status'] === InvoiceStatusEnum::ACCEPTED->value) {
            $query->accept();
        } else {
            $query->reject();
        }

        return $query;
    }

    public function listPortalInvoice(Lead $lead, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = Invoice::with(['lead', 'address'])
            ->whereHas('leads', function ($q) use ($lead) {
                $q->where('lead_id', $lead->id);
            });

        return $query->paginate($perPage);
    }

    public function portalReview($lead_id, $review_id, $request): LeadReview
    {
        $review = LeadReview::where('lead_id', $lead_id)->where('id', $review_id)->update([
            'stars' => $request['stars'],
            'review' => $request['review']
        ]);

        $lead = Lead::find($lead_id);
        $company = CompanyReputation::where('company_id', $lead->company_id)->first();

        Mail::to($lead->email)->queue(new LeadAfterReviewSend($company->subject, $company->mail_template));

        return $review;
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
