<?php

namespace App\Repositories\Dashboard\Agreement;

use App\Helpers\FileHelper;
use App\Models\Agreement;
use App\Models\AgreementLead;
use App\Models\AgreementPaymentTerm;
use App\Models\CompanyProductCategory;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Str;

class AgreementRepository implements AgreementRepositoryInterface
{
    public function listAgreements(Request $request): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $query = Agreement::where('company_id', $mainCompany->id)->with('lead')
        ->filter($filters)
        ->search($search);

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

        return DB::transaction(function () use ($data, $mainCompany) {
            $agreement = Agreement::create($data);
            
            // create agreement leads
            if (!empty($data['leads'])) {
                foreach ($data['leads'] as $value) {
                    $agreement->agremeentLeads()->create([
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
                    $agreement->agremeentItems()->create($value);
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
                            'quantity' => $value['quantity'],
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

            return $agreement->load(['lead.address', 'quote','agremeentExclusions', 'agremeentPayment', 'agremeentAttachments']);
        });
        
    }

    public function showAgreement(Agreement $data): Agreement
    {
        return $data->load([
        'lead.address',
        'quote',
        'agremeentItems',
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
                $existingLeadIds = $agreement->agremeentLeads->pluck('lead_id')->toArray();
                $leadTodelete = array_diff($existingLeadIds, $input['leads']);
                if (!empty($leadTodelete)) {
                    $agreement->agremeentLeads()->whereIn('lead_id', $leadTodelete)->delete();
                }
                foreach ($input['leads'] as $leadIds) {
                    if (!in_array($leadIds, $existingLeadIds)) {
                        $agreement->agremeentLeads()->create(['lead_id' => $leadIds]);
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
                $existingActivityIds = $agreement->agremeentItems->pluck('id')->toArray();
                $updatedActivityIds = [];
                foreach ($input['items'] as $itemData) {
                if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = $agreement->agremeentItems()->find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedActivityIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = $agreement->agremeentItems()->create($itemData);
                        $updatedActivityIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $activityTodelete = array_diff($existingActivityIds, $updatedActivityIds);
                if (!empty($activityTodelete)) {
                    $quote->agremeentItems()->whereIn('id', $activityTodelete)->delete();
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
                        'total_amount'      => $input['payment']['total_amount']
                    ]);
                } else {
                    $payment->update([
                        'payment_method'    => $input['payment']['payment_method'],
                        'total_amount'      => $input['payment']['total_amount']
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
                            $newItem = AgreementPaymentTerm::create($itemData);
                            $updatedTermIds[] = $newItem->id;
                        }
                    }
                    // Delete items not in the update request
                    $termTodelete = array_diff($existingTermIds, $updatedTermIds);
                    if (!empty($termTodelete)) {
                        $quote->agreementPaymentTerms()->whereIn('id', $termTodelete)->delete();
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
                        $newItem = $agreement->agremeentExclusions()->create($itemData);
                        $updatedExclusionsIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $exclusionTodelete = array_diff($existingExclusionIds, $updatedExclusionsIds);
                if (!empty($exclusionTodelete)) {
                    $quote->agremeentExclusions()->whereIn('id', $exclusionTodelete)->delete();
                }
            }

            // update agreement attachments
            if (!empty($input['attachments'])) {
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
                        'url' => $attachmentData['url'],
                        'name' => $file->getClientOriginalName(),
                        'path' => $attachmentData['path']
                    ]);
                }
                $existingAttachmentIds = $agreement->agremeentAttachments->pluck('id')->toArray();
                $updatedAttachmentsIds = [];
                foreach ($input['attachments'] as $itemData) {
                if (!empty($itemData['id'])) {
                        // Update existing item
                        $item = $agreement->agremeentAttachments()->find($itemData['id']);
                        if ($item) {
                            $item->update($itemData);
                            $updatedAttachmentsIds[] = $item->id;
                        }
                    } else {
                        // Create new item
                        $newItem = $agreement->agremeentAttachments()->create($itemData);
                        $updatedAttachmentsIds[] = $newItem->id;
                    }
                }
                // Delete items not in the update request
                $attachmentsTodelete = array_diff($existingAttachmentIds, $updatedAttachmentsIds);
                if (!empty($attachmentsTodelete)) {
                    $quote->agremeentAttachments()->whereIn('id', $attachmentsTodelete)->delete();
                }
            }

            return $agreement->load(['lead.address', 'quote','agremeentExclusions', 'agremeentPayment', 'agremeentAttachments']);
        });
    }

}
