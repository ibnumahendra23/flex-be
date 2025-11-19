<?php

namespace App\Repositories\Dashboard\Lead;

use App\Enums\InvoiceStatusEnum;
use App\Helpers\FileHelper;
use App\Mail\Lead\LeadReviewSend;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadDocument;
use App\Models\LeadNote;
use App\Models\LeadReview;
use App\Models\Pipeline;
use App\Models\PipelineCard;
use App\Models\Quote;
use Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class LeadRepository implements LeadRepositoryInterface
{
    public function index(Request $request, array $companyIds = []): LengthAwarePaginator
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);
        $filters = (array) $request->input('filters', []);
        $sorts   = (array) $request->input('sorts', []);

        $user = auth()->user();
        $mainCompany = $user->mainCompany();

        $query = Lead::with(['address'])->where('company_id', $mainCompany->id)
            ->filter($filters)
            ->search($search);

        if (!empty($sorts)) {
            $query->sorts($sorts);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function store(array $input, array $wozWarde): Lead
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();

        $input['status'] = 'new_lead';
        $lead = Lead::create($input);

        $lead->pipelines()->create([
            'company_id' => $mainCompany->id,
            'pipeline_card_id' => PipelineCard::where('company_id', $mainCompany->id)->where('category', 'new_lead')->get()->first()->id,
        ]);

        $lead->woz_warde()->create([
            'woz_value' => $wozWarde['woz_value'] ?? 0,
            'gross_salary' => $wozWarde['gross_annual_salary'] ?? 0,
            'property_type' => $wozWarde['property_type'] ?? 0,
            'construction_year' => $wozWarde['construction_year'] ?? 0,
            'property_size' => $wozWarde['property_size'] ?? 0,
            'address' => $wozWarde['address'] ?? '-',
        ]);

        return $lead;
    }

    public function update(Lead $lead, array $input): Lead
    {
        $lead->update($input);
        return $lead;
    }

    public function getByIds(array $ids): Collection
    {
        return Lead::withTrashed()
            ->with(['address' => fn($q) => $q->withTrashed()])
            ->whereIn('id', $ids)
            ->get();
    }

    public function show(Lead $lead): Lead
    {
        return $lead->load('address', 'company.latest_address', 'woz_warde');
    }

    public function destroy(Lead $lead, bool $force = false): Lead
    {
        $lead->loadMissing(['address' => fn($q) => $q->withTrashed()]);

        if ($force && $lead->trashed()) {
            $lead->forceDelete();
        } else {
            $lead->delete();
        }

        return $lead;
    }

    public function detailSummary(Lead $lead): array
    {
        $invoices = Invoice::whereHas('leads', function ($q) use ($lead) {
            $q->where('lead_id', $lead->id);
        })->orderBy('created_at', 'desc')->get();

        $lastQuote = Quote::whereHas('quoteLeads', function ($q) use ($lead) {
            $q->where('lead_id', $lead->id);
        })->orderBy('created_at', 'desc')->first();

        $totalValue = $invoices->sum('total_amount');
        $paid = $invoices->where('status', InvoiceStatusEnum::PAID->value)->sum('total_amount');
        $lastInvoice = $invoices->first();

        return [
            'total_value' => $totalValue,
            'paid' => $paid,
            'last_quote' => $lastQuote ? $lastQuote->status : null,
            'last_invoice' => $lastInvoice ? $lastInvoice->status : null,
        ];
    }

    // ==================================== Lead Notes ==================================\\
    public function listLeadNotes(Lead $data, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = $data->notes();

        return $query->paginate($perPage);
    }

    public function storeLeadNote(Lead $data, array $input): LeadNote
    {
        $input['created_by'] = Auth::user()->id;

        return $data->notes()->create($input);
    }

    public function destroyLeadNotes(LeadNote $leadNote, bool $force = false): LeadNote
    {
        if ($force) {
            $leadNote->forceDelete();
        } else {
            $leadNote->delete();
        }

        return $leadNote;
    }
    public function getLeadNoteByIds(array $ids): Collection
    {
        return LeadNote::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    // ==================================== Lead Documents ==================================\\
    public function listLeadDocuments(Lead $data, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $category = $request->input('category', 'all');

        $query = LeadDocument::where('lead_id', $data->id);

        if ($category !== 'all' && $category !== '' && $category !== null) {
            $query->where('category', $category);
        }

        return $query->paginate($perPage);
    }

    public function storeLeadDocument(Lead $data, array $input): Collection
    {
        $user = auth()->user();
        $mainCompany = $user->mainCompany();
        $collection = collect();
        if (request()->hasFile('documents')) {
            foreach (request()->file('documents') as $file) {
                $attachmentData = FileHelper::uploadFile(
                    $file,
                    $mainCompany->id,
                    'lead_documents',
                    'company',
                    null
                );

                $collection->add(
                    $data->documents()->create([
                        'category' => $input['category'],
                        'title' => $input['title'],
                        'name' => $file->getClientOriginalName(),
                        'url' => $attachmentData['url'],
                        'path' => $attachmentData['path']
                    ])
                );
            }
        }
        return $collection;
    }

    public function destroyLeadDocuments(LeadDocument $leadDocument, bool $force = false): LeadDocument
    {
        if ($force) {
            $leadDocument->forceDelete();
            FileHelper::deleteMultipleFiles([$leadDocument->path]);
        } else {
            $leadDocument->delete();
        }

        return $leadDocument;
    }
    public function getLeadDocumentByIds(array $ids): Collection
    {
        return LeadDocument::withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function listActivities(Lead $data, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);
        $category = $request->input('category', 'all');

        $query = LeadActivity::where('lead_id', $data->id);

        return $query->paginate($perPage);
    }

    public function listReview(Lead $data, $request): LengthAwarePaginator
    {
        $perPage = $request->input('per_page', 10);

        $query = LeadReview::where('lead_id', $data->id);

        return $query->paginate($perPage);
    }
}
