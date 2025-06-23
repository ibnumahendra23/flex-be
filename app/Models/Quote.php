<?php

namespace App\Models;

use App\Enums\QuoteStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quote extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'company_id',
        'lead_id',
        'quote_number',
        'title',
        'description',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'discount_type',
        'total_amount',
        'total_inc_vat',
        'status',
        'valid_until',
        'issue_date',
        'terms_conditions',
        'notes',
        'location',
        'planned_start_date',
        'concept_at',
        'sent_at',
        'accepted_at',
        'rejected_at',
        'revised_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => QuoteStatusEnum::class,
        'valid_until' => 'date',
        'issue_date' => 'date',
        'planned_start_date' => 'datetime',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'revised_at' => 'datetime',
    ];

    public function quoteMembers()
    {
        return $this->hasMany(QuoteMember::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class)->using(QuoteMember::class);
    }

    public function quoteAddresses()
    {
        return $this->hasOne(QuoteAddress::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quote) {
            if (empty($quote->quote_number)) {
                $quote->quote_number = self::generateQuoteNumber();
            }

            if (empty($quote->issue_date)) {
                $quote->issue_date = now()->format('Y-m-d');
            }

            // Set valid_until to 30 days from issue_date if not provided
            if (empty($quote->valid_until)) {
                $quote->valid_until = now()->addDays(30)->format('Y-m-d');
            }
        });

        static::saved(function ($quote) {
            $quote->calculateTotals();
        });
    }

    /**
     * Generate unique quote number
     */
    public static function generateQuoteNumber(): string
    {
        $year = now()->year;
        $lastQuote = self::where('quote_number', 'like', "QT-{$year}-%")->latest('id')->first();
        
        if ($lastQuote) {
            $lastNumber = (int) substr($lastQuote->quote_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "QT-{$year}-{$newNumber}";
    }

    /**
     * Calculate and update totals
     */
    public function calculateTotals(): void
    {
        $items = $this->quoteItems;
        
        $subtotal = $items->sum('total');
        $taxAmount = $subtotal * ($this->tax_rate / 100);
        $totalAmount = $subtotal + $taxAmount - $this->discount_amount;

        $this->updateQuietly([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ]);
    }

    /**
     * Send quote
     */
    public function send(): void
    {
        $this->update([
            'status' => QuoteStatusEnum::SENT,
            'sent_at' => now(),
        ]);
    }

    /**
     * Accept quote
     */
    public function accept(): void
    {
        $this->update([
            'status' => QuoteStatusEnum::ACCEPTED,
            'accepted_at' => now(),
        ]);
    }

    /**
     * Reject quote
     */
    public function reject(): void
    {
        $this->update([
            'status' => QuoteStatusEnum::REJECTED,
            'rejected_at' => now(),
        ]);
    }

    /**
     * Mark quote as expired
     */
    public function markAsExpired(): void
    {
        $this->update([
            'status' => QuoteStatusEnum::EXPIRED,
        ]);
    }

    /**
     * Convert quote to invoice
     */
    public function convertToInvoice(): Invoice
    {
        $invoice = Invoice::create([
            'company_id' => $this->company_id,
            'lead_id' => $this->lead_id,
            'title' => $this->title,
            'description' => $this->description,
            'subtotal' => $this->subtotal,
            'tax_rate' => $this->tax_rate,
            'tax_amount' => $this->tax_amount,
            'discount_amount' => $this->discount_amount,
            'total_amount' => $this->total_amount,
            'issue_date' => now()->format('Y-m-d'),
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'terms_conditions' => $this->terms_conditions,
            'notes' => $this->notes,
        ]);

        // Copy quote items to invoice items
        foreach ($this->quoteItems as $quoteItem) {
            $invoice->invoiceItems()->create([
                'description' => $quoteItem->description,
                'quantity' => $quoteItem->quantity,
                'unit_price' => $quoteItem->unit_price,
                'total' => $quoteItem->total,
            ]);
        }

        // Update quote status
        $this->update(['status' => QuoteStatusEnum::CONVERTED]);

        return $invoice;
    }

    /**
     * Check if quote is expired
     */
    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast() && $this->status !== QuoteStatusEnum::ACCEPTED;
    }

    /**
     * Mark quote as revised
     */
    public function markAsRevised(): void
    {
        $this->update([
            'status' => QuoteStatusEnum::REVISED,
            'revised_at' => now(),
        ]);
    }

    // Relationships
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    // Scopes
    public function scopeByStatus($query, QuoteStatusEnum $status)
    {
        return $query->where('status', $status);
    }

    public function scopeExpired($query)
    {
        return $query->where('valid_until', '<', now()->format('Y-m-d'))
                    ->whereNotIn('status', [QuoteStatusEnum::ACCEPTED, QuoteStatusEnum::CONVERTED]);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [QuoteStatusEnum::DRAFT, QuoteStatusEnum::SENT, QuoteStatusEnum::VIEWED]);
    }
}
