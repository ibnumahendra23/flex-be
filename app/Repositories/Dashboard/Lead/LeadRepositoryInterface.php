<?php

namespace App\Repositories\Dashboard\Lead;

use App\Models\Lead;
use App\Models\LeadNote;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use App\Models\User;

interface LeadRepositoryInterface
{
    public function index(Request $request): LengthAwarePaginator;
    public function getByIds(array $ids): Collection;
    public function show(Lead $data): Lead;
    public function store(array $input): Lead;
    public function update(Lead $data, array $input): Lead;
    public function destroy(Lead $data, bool $force = false): Lead;

    public function detailSummary(Lead $lead): array;
    
    public function listLeadNotes(Lead $data, $request): LengthAwarePaginator;
    public function storeLeadNote(Lead $data, array $input): LeadNote;
    public function destroyLeadNotes(LeadNote $leadNote, bool $force = false): LeadNote;
    public function getLeadNoteByIds(array $ids): Collection;
}
