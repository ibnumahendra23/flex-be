<?php

namespace App\Services;

use App\Helpers\FileHelper;
use App\Models\Agreement;
use App\Models\Invoice;
use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File as LocalFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfStorageService
{
    public static function generateQuotePdf(Quote $quote, bool $force = true): Quote
    {
        return self::generate(
            $quote,
            ['company.latest_address', 'leads.address', 'quoteItems.product', 'quoteAddresses'],
            'pdf.quotation',
            self::buildFileName('Quotation', $quote->quote_number, (string) $quote->id),
            'quotes',
            $force
        );
    }

    public static function generateAgreementPdf(Agreement $agreement, bool $force = true): Agreement
    {
        return self::generate(
            $agreement,
            ['company.latest_address', 'lead.address', 'agreementItems.product', 'agremeentExclusions', 'agremeentPayment.terms', 'agreementAddress', 'quote'],
            'pdf.agreement',
            self::buildFileName('Agreement', $agreement->agreement_number, (string) $agreement->id),
            'agreements',
            $force
        );
    }

    public static function generateInvoicePdf(Invoice $invoice, bool $force = true): Invoice
    {
        return self::generate(
            $invoice,
            ['company.latest_address', 'items.product', 'lead.address', 'address'],
            'pdf.invoice',
            self::buildFileName('Invoice', $invoice->invoice_number, (string) $invoice->id),
            'invoices',
            $force
        );
    }

    protected static function generate(Model $model, array $relations, string $view, string $fileName, string $feature, bool $force)
    {
        $model->refresh();

        $needsRefresh = false;

        if ($model->pdf_path) {
            $disk = Storage::disk('s3');
            if (!$disk->exists($model->pdf_path)) {
                $needsRefresh = true;
            } elseif ($model->updated_at) {
                $pdfModified = Carbon::createFromTimestamp($disk->lastModified($model->pdf_path));
                $updatedAt = Carbon::parse($model->updated_at);
                if ($pdfModified->lessThan($updatedAt)) {
                    $needsRefresh = true;
                }
            }
        }

        if (!$force && $model->pdf_url && !$needsRefresh) {
            if (!$model->pdf_path && ($path = FileHelper::pathFromUrl($model->pdf_url))) {
                $model->forceFill(['pdf_path' => $path])->save();
            }

            return $model->fresh();
        }

        $data = $model->load($relations);
        $pdf = Pdf::loadView($view, ['content' => $data->toArray()]);

        $tmpDir = storage_path('app/tmp');
        if (!LocalFile::isDirectory($tmpDir)) {
            LocalFile::makeDirectory($tmpDir, 0777, true, true);
        }

        $tmpFile = $tmpDir . '/' . Str::uuid()->toString() . '-' . $fileName;
        file_put_contents($tmpFile, $pdf->output());

        $uploadedFile = new UploadedFile($tmpFile, $fileName, 'application/pdf', null, true);

        $entityId = (string) ($model->company_id ?? $model->id);
        $oldPath = $model->pdf_path ?: FileHelper::pathFromUrl($model->pdf_url);
        $upload = FileHelper::uploadFile($uploadedFile, $entityId, $feature, 'company', $oldPath);

        LocalFile::delete($tmpFile);

        $model->forceFill([
            'pdf_url' => $upload['url'],
            'pdf_path' => $upload['path'],
        ])->save();

        return $model->fresh();
    }

    public static function buildFileName(string $prefix, ?string $number, string $fallback): string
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
