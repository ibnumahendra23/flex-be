<?php

namespace App\Repositories\Dashboard\Agreement;

use App\Enums\AgreementStatusEnum;
use App\Exceptions\TranslatableException;
use App\Helpers\FileHelper;
use App\Mail\Agreement\AgreementSend;
use App\Models\Agreement;
use App\Models\AgreementLead;
use App\Models\AgreementPaymentTerm;
use App\Models\CompanyProductCategory;
use App\Models\Lead;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AgreementRepository implements AgreementRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $lead  = $request->input('lead');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Agreement::where('company_id', $mainCompany->id)->with('lead')
            ->filter($filters)
            ->search($search, $lead);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        return $query->paginate($perPage);
    }

    public function storeAgreement(array $data): Agreement
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $data['company_id'] = $mainCompany->id;
        $data['created_by'] = $user->id;
        return DB::transaction(function () use ($data, $mainCompany) {
            $agreement = Agreement::create($data);

            // create agreement leads
            if (!empty($data['leads'])) {
                foreach ($data['leads'] as $value) {
                    $agreement->agreementLeads()->create([
                        'lead_id' => $value
                    ]);
                };
            }

            // create agreement quotes
            if (!empty($data['quotes'])) {
                foreach ($data['quotes'] as $value) {
                    $agreement->agremeentQuotes()->create([
                        'quote_id' => $value
                    ]);
                };
            }

            // create agreement activity
            if (!empty($data['items'])) {
                foreach ($data['items'] as $value) {
                    $agreement->agreementItems()->create($value);
                };
            }

            // create agreement address
            if (!empty($data['address'])) {
                $agreement->agreementAddress()->create([
                    'street' => $data['address']['street'],
                    'postal_code' => $data['address']['postal_code'],
                    'house_number' => $data['address']['house_number'],
                    'house_number_addition' => $data['address']['house_number_addition'] ?? null,
                    'city' => $data['address']['city'],
                    'province' => $data['address']['province'] ?? null,
                ]);
            }

            // create agreement payment
            if (!empty($data['payment'])) {
                $payment = $agreement->agremeentPayment()->create([
                    'payment_method'    => $data['payment']['payment_method'],
                    'total_cash'      => $data['payment']['total_cash']
                ]);

                // create agreement payment terms
                if (!empty($data['payment']['terms'])) {
                    foreach ($data['payment']['terms'] as $value) {
                        AgreementPaymentTerm::create([
                            'payment_id' => $payment->id,
                            'description' => $value['description'],
                            'status' => $value['status'],
                            'percentage' => $value['percentage'],
                            'total_price' => $value['total_price']

                        ]);
                    }
                }
            }

            // create agreement exclusions
            if (!empty($data['exclusions'])) {
                foreach ($data['exclusions'] as $value) {
                    $agreement->agremeentExclusions()->create([
                        'description' => $value
                    ]);
                };
            }

            // create agreement attachments
            if (request()->hasFile('attachments')) {
                foreach (request()->file('attachments') as $file) {
                    $attachmentData = FileHelper::uploadFile(
                        $file,
                        $mainCompany->id,
                        'contracts',
                        'company',
                        null
                    );

                    $agreement->agremeentAttachments()->create([
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ]);
                }
            }

            $agreement->activities()->create([
                'type' => 'agreement',
                'lead_id' => $data['leads'][0]
            ]);

            return $agreement->load(['lead.address', 'quote', 'agremeentExclusions', 'agremeentPayment', 'agremeentAttachments']);
        });
    }

    public function showAgreement(Agreement $data): Agreement
    {
        return $data->load([
            'lead.address',
            'quote',
            'agreementItems.product',
            'agremeentExclusions',
            'agremeentAttachments',
            'agremeentPayment.terms',
            'agreementAddress',
        ]);
    }

    public function getByIds(array $ids): Collection
    {
        return Agreement::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function destroyAgreement(Agreement $agreement, bool $force = false): Agreement
    {
        if ($force && $agreement->trashed()) {
            $agreement->forceDelete();
        } else {
            $agreement->delete();
        }

        return $agreement;
    }

    public function updateAgreement(Agreement $agreement, array $input): Agreement
    {
        return DB::transaction(function () use ($agreement, $input) {
            $agreement->update($input);

            // update agreement leads
            if (!empty($input['leads'])) {
                $existingLeadIds = $agreement->agreementLeads->pluck('lead_id')->toArray();
                $leadTodelete = array_diff($existingLeadIds, $input['leads']);
                if (!empty($leadTodelete)) {
                    $agreement->agreementLeads()->whereIn('lead_id', $leadTodelete)->delete();
                }
                foreach ($input['leads'] as $leadIds) {
                    if (!in_array($leadIds, $existingLeadIds)) {
                        $agreement->agreementLeads()->create(['lead_id' => $leadIds]);
                    }
                }
            }

            // update agreement quotes
            if (!empty($input['quotes'])) {
                $existingQuoteIds = $agreement->agremeentQuotes->pluck('quote_id')->toArray();
                $quoteTodelete = array_diff($existingQuoteIds, $input['quotes']);
                if (!empty($quoteTodelete)) {
                    $agreement->agremeentQuotes()->whereIn('quote_id', $quoteTodelete)->delete();
                }
                foreach ($input['quotes'] as $quote) {
                    if (!in_array($quote, $existingQuoteIds)) {
                        $agreement->agremeentQuotes()->create(['quote_id' => $quote]);
                    }
                }
            }

            // update agreement activity
            if (!empty($input['items'])) {
                $existingActivityIds = $agreement->agreementItems->pluck('id')->toArray();
                $updatedActivityIds = [];
                foreach ($input['items'] as $itemData) {
                    if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = $agreement->agreementItems()->find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedActivityIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = $agreement->agreementItems()->create($itemData);
                        $updatedActivityIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $activityTodelete = array_diff($existingActivityIds, $updatedActivityIds);
                if (!empty($activityTodelete)) {
                    $agreement->agreementItems()->whereIn('id', $activityTodelete)->delete();
                }
            }

            // update agreement address
            if (!empty($input['address']['street']) && !empty($input['address']['postal_code']) && !empty($input['address']['house_number']) && !empty($input['address']['city'])) {
                $agreementAddress = $agreement->agreementAddress()->first();
                if (!$agreementAddress) {
                    $agreement->agreementAddress()->create([
                        'street' => $input['address']['street'],
                        'postal_code' => $input['address']['postal_code'],
                        'house_number' => $input['address']['house_number'],
                        'house_number_addition' => $input['address']['house_number_addition'] ?? null,
                        'city' => $input['address']['city'],
                        'province' => $input['address']['province'] ?? null,
                    ]);
                } else {
                    $agreementAddress->update($input['address']);
                }
            }


            // update agreement payment
            if (!empty($input['payment'])) {
                $payment = $agreement->agremeentPayment()->first();
                if (!$payment) {
                    $payment = $agreement->agremeentPayment()->create([
                        'payment_method'    => $input['payment']['payment_method'],
                        'total_cash'      => $input['payment']['total_cash']
                    ]);
                } else {
                    $payment->update([
                        'payment_method'    => $input['payment']['payment_method'],
                        'total_cash'      => $input['payment']['total_cash']
                    ]);
                }

                // update agreement payment terms
                if (!empty($input['payment']['terms'])) {
                    $existingTermIds = AgreementPaymentTerm::where('payment_id', $payment->id)->get()->pluck('id')->toArray();
                    $updatedTermIds = [];
                    foreach ($input['payment']['terms'] as $itemData) {
                        if (!empty($itemData['id'])) {
                            // Update existing item
                            $item = AgreementPaymentTerm::find($itemData['id']);
                            if ($item) {
                                $item->update($itemData);
                                $updatedTermIds[] = $item->id;
                            }
                        } else {
                            // Create new item
                            $newItem = AgreementPaymentTerm::create([
                                'payment_id' => $payment->id,
                                ...$itemData
                            ]);
                            $updatedTermIds[] = $newItem->id;
                        }
                    }
                    // Delete items not in the update request
                    $termTodelete = array_diff($existingTermIds, $updatedTermIds);
                    if (!empty($termTodelete)) {
                        AgreementPaymentTerm::whereIn('id', $termTodelete)->delete();
                    }
                }
            }


            // update agreement exclusions
            if (!empty($input['exclusions'])) {
                $existingExclusionIds = $agreement->agremeentExclusions->pluck('id')->toArray();
                $updatedExclusionsIds = [];
                foreach ($input['exclusions'] as $itemData) {
                    if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = $agreement->agremeentExclusions()->find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedExclusionsIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = $agreement->agremeentExclusions()->create([
                            'description' => $itemData
                        ]);
                        $updatedExclusionsIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $exclusionTodelete = array_diff($existingExclusionIds, $updatedExclusionsIds);
                if (!empty($exclusionTodelete)) {
                    $agreement->agremeentExclusions()->whereIn('id', $exclusionTodelete)->delete();
                }
            }

            // update agreement attachments
            $allAttachments = $input['urls'] ?? [];
            if (!empty($input['attachments']) && request()->hasFile('attachments')) {

                $user = auth()->user();
                $mainCompany = $user->mainCompany();
                foreach (request()->file('attachments') as $file) {
                    $attachmentData = FileHelper::uploadFile(
                        $file,
                        $mainCompany->id,
                        'contracts',
                        'company',
                        null
                    );

                    $agreement->agremeentAttachments()->create([
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ]);
                    $allAttachments[] = $attachmentData['url'];
                }
            }
            // delete agreement attachments
            $existingAttachmentUrl = $agreement->agremeentAttachments->pluck('url', 'path')->toArray();
            $attachmentTodelete = array_diff($existingAttachmentUrl, $allAttachments);
            FileHelper::deleteMultipleFiles(array_keys($attachmentTodelete));
            $agreement->agremeentAttachments()->whereIn('url', array_values($attachmentTodelete))->delete();

            return $agreement->load(['lead.address', 'quote', 'agremeentExclusions', 'agremeentPayment', 'agremeentAttachments']);
        });
    }

    public function send(Agreement $data, array $input): Agreement
    {
        $data->send();
        $data->with([
            'lead.address',
            'quote',
            'agreementItems.product',
            'agremeentExclusions',
            'agremeentPayment.terms',
            'agreementAddress'
        ]);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();

        // 1. Generate the PDF
        $data = $data->load('company', 'agreementItems.product', 'lead.address');
        // dd($data->toArray());
        $pdf = Pdf::loadView('pdf.agreement', ['content' => $data->toArray()]);

        // create folder tmp on storage
        $path = storage_path('app/tmp');
        if (!File::isDirectory($path)) { // Check if the directory already exists
            File::makeDirectory($path, 0777, true, true); // Create the directory recursively with permissions
        }

        // 2. Simpan PDF ke temporary file lokal untuk diupload oleh FileHelper
        $pdfFileName = $this->formatPdfFileName('Agreement', $data->agreement_number ?? null, (string) $data->id);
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
            'agreements',
            'company',
            null
        );

        // Pastikan $attachmentData berisi URL publik dari file di S3
        // Asumsi: $attachmentData['url'] atau $attachmentData->url adalah link ke S3
        $attachmentLink = $attachmentData['url'] ?? null; // Sesuaikan jika strukturnya berbeda

        // 5. Kirim email untuk setiap penerima
        foreach ($input['emails'] as $to) {
            Mail::to($to)->queue(new AgreementSend($data->id, $attachmentLink, $mainCompany, $input)); // Kirim link S3 & path file lokal
        }

        // 6. Hapus temporary file setelah selesai diupload dan dikirim
        unlink($pdfTempFilePath);

        return $data->fresh(['lead', 'agreementItems']);
    }

    public function portalAgreement(string $lead, string $agreement): Agreement
    {
        $query = Agreement::where('id', $agreement)
            ->with([
                'lead.address',
                'quote',
                'agreementItems.product',
                'agremeentExclusions',
                'agremeentAttachments',
                'agremeentPayment.terms',
                'agreementAddress',
                'company'
            ])
            ->whereHas('agreementLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();
        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        return $query;
    }

    public function portalAgreementStatus(string $lead, string $agreement, array $input): Agreement
    {
        $query = Agreement::where('id', $agreement)
            ->whereHas('agreementLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();

        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }

        if ($input['status'] === AgreementStatusEnum::ACCEPTED->value) {
            $query->accept();
            $attachmentData = FileHelper::uploadFile(
                $input['customer_signature'],
                'lead',
                'agreement',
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

    public function portalAgreementRevision(string $lead, string $agreement, array $input): Agreement
    {
        $query = Agreement::where('id', $agreement)
            ->whereHas('agreementLeads', function ($q) use ($lead) {
                $q->where('lead_id', $lead);
            })->first();

        if (!$query) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }
        $query->revise();
        $query->agreementRevisions()->create([
            'note' => $input['revision_note']
        ]);

        return $query;
    }

    public function listPortalAgreement(Lead $lead, Request $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = Agreement::with(['lead', 'agreementAddress'])
            ->whereHas('lead', function ($q) use ($lead) {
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
