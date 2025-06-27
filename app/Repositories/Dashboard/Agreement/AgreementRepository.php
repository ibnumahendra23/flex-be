<?php

namespace App\Repositories\Dashboard\Agreement;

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

        return DB::transaction(function () use ($data) {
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
            if (!empty($data['activities'])) {
                foreach ($data['activities'] as $value) {
                    $agreement->agremeentActivities()->create($value);
                };
            }

            // create agreement payment
            if (!empty($data['payment'])) {
                $payment = $agreement->agremeentPayment()->create([
                    'payment_method'    => $data['payment']['payment_method'],
                    'total_percentage'  => $data['payment']['total_percentage'],
                    'total_amount'      => $data['payment']['total_amount']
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
            if (!empty($data['attachments'])) {
                foreach ($data['attachments'] as $value) {
                    $agreement->agremeentAttachments()->create([
                        'path' => $value
                    ]);
                };
            }
            return $agreement;
        });
        
    }

    public function showAgreement(Agreement $data): Agreement
    {
        $result = $data->load(['lead.address', 'quote','agremeentExclusions', 'agremeentPayment', 'agremeentAttachments']);
        return $result;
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

}
