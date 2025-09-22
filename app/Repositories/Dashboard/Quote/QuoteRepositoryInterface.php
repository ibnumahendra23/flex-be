<?php

namespace App\Repositories\Dashboard\Quote;

use App\Models\Quote;
use App\Models\Invoice;
use App\Enums\QuoteStatusEnum;
use App\Models\Lead;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface QuoteRepositoryInterface
{
    /**
     * Get paginated quotes with optional filters
     */
    public function index(Request $request): LengthAwarePaginator;

    /**
     * Get quote by ID
     */
    public function show(Quote $quote): Quote;

    public function getByIds(array $ids): Collection;

    /**
     * Create new quote
     */
    public function store(array $data): Quote;

    /**
     * Update quote
     */
    public function update(Quote $quote, array $data): Quote;

    /**
     * Delete quote
     */
    public function destroy(Quote $quote, bool $force = false): Quote;
    
    /**
     * Send quote
     */
    public function send(Quote $data, array $input): Quote;
    
    /**
     * Update quote status
     */
    public function updateStatus(Quote $quote, QuoteStatusEnum $status): Quote;
    
    /**
     * Convert quote to invoice
     */
    public function convertToInvoice(string $id): Invoice;

    /**
     * Get quotes by status
     */
    public function byStatus(QuoteStatusEnum $status): Collection;

    /**
     * Get expired quotes
     */
    public function expired(): Collection;

    /**
     * Search quotes
     */
    public function search(string $query): Collection;
    
    /**
     * Get quote statistics
     */
    public function statistics(): array;
    
    /**
     * Mark expired quotes
     */
    public function markExpired(): int;

    public function portalQuote(string $lead, string $quote): Quote;
    public function portalQuoteStatus(string $lead, string $quote, array $input): Quote;
    public function portalQuoteRevision(string $lead, string $quote, array $input): Quote;
    public function listPortalQuote(Lead $lead, Request $request) : LengthAwarePaginator;
}
