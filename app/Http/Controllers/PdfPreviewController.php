<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Agreement;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PdfPreviewController extends Controller
{
    /**
     * Generate inline PDF stream for a quote.
     */
    public function quote(Quote $quote): Response
    {
        $content = $quote->load([
            'company.latest_address',
            'leads.address',
            'quoteItems.product',
            'quoteAddresses',
        ])->toArray();

        $content = $this->sanitizeUtf8($content);

        return $this->stream('pdf.quotation', $content, 'quotation-' . $quote->quote_number . '.pdf');
    }

    /**
     * Generate inline PDF stream for an agreement.
     */
    public function agreement(Agreement $agreement): Response|JsonResponse
    {
        try {
            $content = $agreement->load([
                'company.latest_address',
                'lead.address',
                'agreementItems.product',
                'agreementAddress',
                'quote',
                'agremeentExclusions',
                'agremeentPayment.terms',
            ])->toArray();

            // Sanitize UTF-8 encoding
            $content = $this->sanitizeUtf8($content);

            return $this->stream('pdf.agreement', $content, 'agreement-' . $agreement->agreement_number . '.pdf');
        } catch (\Exception $e) {
            // Return plain text error to avoid encoding issues
            return response('PDF generation failed: ' . $e->getMessage(), 500)
                ->header('Content-Type', 'text/plain');
        }
    }

    /**
     * Generate inline PDF stream for an invoice.
     */
    public function invoice(Invoice $invoice): Response
    {
        $content = $invoice->load([
            'company.latest_address',
            'lead.address',
            'items.product',
            'address',
        ])->toArray();

        $content = $this->sanitizeUtf8($content);

        return $this->stream('pdf.invoice', $content, 'invoice-' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Preview raw (unsaved) data.
     * Accepts JSON body: { "type": "quotation|agreement|invoice", "content": { ...same shape... } }
     */
    public function raw(Request $request): Response
    {
        $validated = $request->validate([
            'type' => 'required|string|in:quotation,agreement,invoice',
            'content' => 'required|array',
        ]);

        $view = match ($validated['type']) {
            'quotation' => 'pdf.quotation',
            'agreement' => 'pdf.agreement',
            'invoice' => 'pdf.invoice',
        };

        $fileName = 'preview-' . $validated['type'] . '.pdf';
        return $this->stream($view, $validated['content'], $fileName);
    }

    /**
     * Internal: stream PDF inline with simple caching by content hash.
     */
    protected function stream(string $view, array $content, string $fileName): Response|JsonResponse
    {
        try {
            // Clean output buffer to prevent any stray output
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            // Generate PDF directly without caching to avoid serialization issues
            $pdf = Pdf::loadView($view, ['content' => $content]);
            
            // Stream directly - don't use output() and store in variable
            return $pdf->stream($fileName);
            
        } catch (\Exception $e) {
            // Clean any output buffers before returning error
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            return response('PDF stream failed: ' . $e->getMessage() . "\n\nTrace:\n" . $e->getTraceAsString(), 500)
                ->header('Content-Type', 'text/plain');
        }
    }

    /**
     * Recursively sanitize UTF-8 encoding in arrays.
     */
    protected function sanitizeUtf8(mixed $data): mixed
    {
        if (is_array($data)) {
            return array_map(fn($item) => $this->sanitizeUtf8($item), $data);
        }

        if (is_string($data)) {
            // Remove invalid UTF-8 characters
            return mb_convert_encoding($data, 'UTF-8', 'UTF-8');
        }

        return $data;
    }
}
