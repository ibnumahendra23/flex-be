<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use App\Models\LeadDocument;
use App\Models\LeadNote;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Collection;

interface LeadRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator;
    public function getByIds(array $ids): Collection;
    public function show(Lead $data): Lead;
    public function store(array $input, array $wozWarde): Lead;
    public function update(Lead $data, array $input): Lead;
    public function destroy(Lead $data, bool $force = false): Lead;

    public function detailSummary(Lead $lead): array;
    public function listActivities(Lead $data, $request): LengthAwarePaginator;

    public function listLeadNotes(Lead $data, $request): LengthAwarePaginator;
    public function storeLeadNote(Lead $data, array $input): LeadNote;
    public function destroyLeadNotes(LeadNote $leadNote, bool $force = false): LeadNote;
    public function getLeadNoteByIds(array $ids): Collection;

    public function listLeadDocuments(Lead $data, $request): LengthAwarePaginator;
    public function storeLeadDocument(Lead $data, array $input): Collection;
    public function destroyLeadDocuments(LeadDocument $leadDocument, bool $force = false): LeadDocument;
    public function getLeadDocumentByIds(array $ids): Collection;

    public function listReview(Lead $data, $request): LengthAwarePaginator;
}
