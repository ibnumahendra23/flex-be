<?php

namespace App\Services\Dashboard;

use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Repositories\Dashboard\Lead\LeadRepositoryInterface;
use App\Repositories\Dashboard\LeadAddress\LeadAddressRepositoryInterface;
use App\Enums\LeadStatusEnum;
use App\Exceptions\TranslatableException;
use App\Models\LeadNote;
use App\Services\OpenAiLeadService;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LeadService
{
    public function __construct(
        protected LeadRepositoryInterface $leadRepository,
        protected LeadAddressRepositoryInterface $addressRepository,
        protected OpenAiLeadService $openAiLeadService
    ) {}

    public function index(Request $request): LengthAwarePaginator
    {
        $user = Auth::user();
        $companyIds = $user->companies()->pluck('companies.id')->toArray();
        return $this->leadRepository->index($request, $companyIds);
    }

    public function show(Lead $lead): Lead
    {
        return $this->leadRepository->show($lead);
    }

    public function store(array $input): Lead
    {
        // $wozWarde = $this->openAiLeadService->getAnalyzeOfLead($input['address']['postal_code'], $input['address']['house_number']);
        // dd(json_decode($wozWarde));
        $user = Auth::user();

        $address = $input['address'] ?? [];

        $input['company_id'] = $user->mainCompany()->id;
        // $lead = $this->leadRepository->store($input, collect(json_decode($wozWarde))->toArray());
        $lead = $this->leadRepository->store($input, []);


        if (!empty($address)) {
            $this->addressRepository->create($lead, $address);
        }

        return $lead->fresh('address');
    }

    public function update(Lead $lead, array $input): Lead
    {
        $address = $input['address'] ?? [];
        unset($input['address']);

        $this->leadRepository->update($lead, $input);

        if (!empty($address)) {
            $this->addressRepository->updateOrCreate($lead, $address);
        }

        return $lead->fresh('address');
    }

    public function destroy(array $ids, bool $force = false): Collection
    {
        $leads = $this->leadRepository->getByIds($ids);
        foreach ($leads as $lead) {
            $this->leadRepository->destroy($lead, $force);
        }

        return $leads;
    }

    public function detailSummary(Lead $lead): array
    {
        return $this->leadRepository->detailSummary($lead);
    }

    // ==================================== Lead Notes ==================================\\
    public function listLeadNotes(Lead $data, $request): LengthAwarePaginator
    {
        return $this->leadRepository->listLeadNotes($data, $request);
    }

    public function storeLeadNote(Lead $data, array $input): LeadNote
    {
        return $this->leadRepository->storeLeadNote($data, $input);
    }
    public function destroyLeadNotes(Lead $data, array $ids, bool $force = false): Collection
    {
        $existLead = $this->leadRepository->show($data);

        if (!$existLead) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }
        $leads = $this->leadRepository->getLeadNoteByIds($ids);
        foreach ($leads as $lead) {
            $this->leadRepository->destroyLeadNotes($lead, $force);
        }

        return $leads;
    }

    // ==================================== Lead Documents ==================================\\
    public function listLeadDocuments(Lead $data, $request): LengthAwarePaginator
    {
        return $this->leadRepository->listLeadDocuments($data, $request);
    }

    public function storeLeadDocument(Lead $data, array $input): Collection
    {
        return $this->leadRepository->storeLeadDocument($data, $input);
    }
    public function destroyLeadDocuments(Lead $data, array $ids, bool $force = false): Collection
    {
        $existLead = $this->leadRepository->show($data);

        if (!$existLead) {
            throw new TranslatableException(404, 'api.ERROR.NOT_FOUND', 'api.ERROR.NOT_FOUND');
        }
        $leads = $this->leadRepository->getLeadDocumentByIds($ids);
        foreach ($leads as $lead) {
            $this->leadRepository->destroyLeadDocuments($lead, $force);
        }

        return $leads;
    }

    public function listActivities(Lead $data, $request): LengthAwarePaginator
    {
        return $this->leadRepository->listActivities($data, $request);
    }

    // ==================================== Lead Reviews ==================================\\

    public function listReview(Lead $data, $request): LengthAwarePaginator
    {
        return $this->leadRepository->listReview($data, $request);
    }
}
