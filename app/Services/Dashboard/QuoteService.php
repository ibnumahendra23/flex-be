<?php

namespace App\Services\Dashboard;

use App\Models\Quote;
use App\Models\Invoice;
use App\Enums\QuoteStatusEnum;
use App\Models\Lead;
use App\Repositories\Dashboard\Quote\QuoteRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuoteService
{
    protected $repository;

    public function __construct(QuoteRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get paginated quotes
     */
    public function index(Request $request): LengthAwarePaginator
    {
        // $filters = $request->all();
        // $perPage = $request->input('per_page', 15);
        // $sorts = $request->input('sorts', 'desc');
        return $this->repository->index($request);
    }

    /**
     * Get quote by ID
     */
    public function show(Quote $data): Quote
    {
        return $this->repository->show($data);
    }

    /**
     * Create new quote
     */
    public function store(array $data): Quote
    {
        return $this->repository->store($data);
    }

    /**
     * Update quote
     */
    public function update(Quote $quote, array $data): Quote
    {
        return $this->repository->update($quote, $data);
    }

    /**
     * Delete quote
     */
    public function destroy(array $ids, bool $force = false): Collection
    {
        $quotes = $this->repository->getByIds($ids);
        foreach ($quotes as $quote) {
            $this->repository->destroy($quote, $force);
        }
        
        return $quotes;
    }

    /**
     * Send quote
     */
    public function send(Quote $data, array $input): Quote
    {
        return $this->repository->send($data, $input);
    }

    /**
     * Update quote status
     */
    public function updateStatus(Quote $data, QuoteStatusEnum $status): Quote
    {
        return $this->repository->updateStatus($data, $status);
    }

    /**
     * Convert quote to invoice
     */
    public function convertToInvoice($id): Invoice
    {
        return $this->repository->convertToInvoice($id);
    }

    /**
     * Get quotes by status
     */
    public function byStatus(QuoteStatusEnum $status): Collection
    {
        return $this->repository->byStatus($status);
    }

    /**
     * Get expired quotes
     */
    public function expired(): Collection
    {
        return $this->repository->expired();
    }

    /**
     * Search quotes
     */
    public function search(string $query): Collection
    {
        return $this->repository->search($query);
    }

    /**
     * Get quote statistics
     */
    public function statistics(): array
    {
        return $this->repository->statistics();
    }

    /**
     * Mark expired quotes
     */
    public function markExpired(): int
    {
        return $this->repository->markExpired();
    }

    public function portalQuote(string $lead, string $quote): Quote
    {
        return $this->repository->portalQuote($lead, $quote);
    }

    public function portalQuoteStatus(string $lead, string $quote, array $input): Quote
    {
        return $this->repository->portalQuoteStatus($lead, $quote, $input);
    }

    public function portalQuoteRevision(string $lead, string $quote, array $input): Quote
    {
        return $this->repository->portalQuoteRevision($lead, $quote, $input);
    }

    public function listPortalQuote(Lead $lead, Request $request): LengthAwarePaginator
    {
        return $this->repository->listPortalQuote($lead, $request);
    }
}
