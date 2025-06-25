<?php

namespace App\Models;

use App\Enums\AgreementStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agreement extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'company_id',
        'agreement_number',
        'description',
        'description_work',
        'warranty',
        'start_date',
        'status',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'discount_type',
        'total_inc_vat',
        'total_amount',
        'general_term_conditions'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => AgreementStatusEnum::class
    ];

    // Relation
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function agremeentLeads(): HasMany
    {
        return $this->hasMany(AgreementLead::class);
    }

    public function lead()
    {
        return $this->belongsToMany(Lead::class, 'agreement_leads', 'agreement_id', 'lead_id');
    }

    public function agremeentQuotes(): HasMany
    {
        return $this->hasMany(AgreementQuote::class);
    }

    public function quote()
    {
        return $this->belongsToMany(Quote::class, 'agreement_quotes', 'agreement_id', 'quote_id');
    }

    public function agremeentActivities(): HasMany
    {
        return $this->hasMany(AgreementActivity::class);
    }

    public function agremeentExclusions(): HasMany
    {
        return $this->hasMany(AgreementExclusion::class);
    }

    public function agremeentAttachments(): HasMany
    {
        return $this->hasMany(AgreementAttachment::class);
    }

    public function agremeentPayment(): HasOne
    {
        return $this->hasOne(AgreementPayment::class);
    }

    // Scopes
    public function scopeByStatus($query, AgreementStatusEnum $status)
    {
        return $query->where('status', $status);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quote) {
            if (empty($quote->agreement_number)) {
                $quote->agreement_number = self::generateAgremeentNumber();
            }
        });

        static::saved(function ($quote) {
            $quote->calculateTotals();
        });
    }

    /**
     * Generate unique quote number
     */
    public static function generateAgremeentNumber(): string
    {
        $year = now()->year;
        $lastAgremeent = self::where('agreement_number', 'like', "WO-{$year}-%")->withTrashed()->latest('id')->first();
        if ($lastAgremeent) {
            $lastNumber = (int) substr($lastAgremeent->agreement_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "WO-{$year}-{$newNumber}";
    }

    /**
     * Calculate and update totals
     */
    public function calculateTotals(): void
    {
        $items = $this->agremeentActivities;
        
        $subtotal = $items->sum('total');
        $taxAmount = $subtotal * ($this->tax_rate / 100);
        $totalAmount = $subtotal + $taxAmount - $this->discount_amount;

        $this->updateQuietly([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ]);
    }
}
