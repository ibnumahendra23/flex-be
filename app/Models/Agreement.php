<?php

namespace App\Models;

use App\Enums\AgreementStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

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
        'vat_amount',
        'discount_amount',
        'discount_type',
        'total_inc_vat',
        'total_amount',
        'general_term_conditions',
        'customer_signature',
        'reject_reason',
        'accepted_at',
        'rejected_at',
        'revised_at',
        'sent_at',
        'created_by',
        'pdf_url',
        'pdf_path'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'status' => AgreementStatusEnum::class
    ];

    // Relation
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function agreementLeads(): HasMany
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

    public function agreementItems(): HasMany
    {
        return $this->hasMany(AgreementItem::class);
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

    public function agreementAddress(): HasOne
    {
        return $this->hasOne(AgreementAddress::class);
    }

    public function agreementRevisions(): HasMany
    {
        return $this->hasMany(AgreementRevision::class);
    }

    public function activities()
    {
        return $this->morphMany(LeadActivity::class, 'activityable');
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

        // static::saved(function ($quote) {
        //     $quote->calculateTotals();
        // });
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
        $items = $this->agreementItems;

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
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }

            switch ($field) {
                // case 'status':
                //     // Filter status di pivot company_leads (pakai where pada tabel pivot)
                //     $query->whereHas('companies', function ($q) use ($value) {
                //         $q->where('company_leads.status', $value);
                //     });
                //     break;

                // if you later need a date-range filter:
                // case 'start_date':
                // case 'end_date':
                //     // parse & apply date filters here
                //     break;

                default:
                    // only apply if the column actually exists
                    if (Schema::hasColumn($this->getTable(), $field)) {
                        $query->where($field, $value);
                    }
            }
        }

        return $query;
    }

    /**
     * Apply a free-text search across name/email/phone.
     */
    public function scopeSearch(Builder $query, ?string $search, ?string $leadId): Builder
    {
        if (strlen(trim($search)) === 0) {
            return $query;
        }

        // Kalau ada search
        if ($search !== '') {
            $search  = str_replace(',', '.', $search);

            $query->where(function (Builder $q) use ($search) {
                $q->where('agreement_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('start_date', 'like', "%{$search}%")
                    ->orWhere('total_inc_vat', 'like', "%{$search}%")
                    ->orWhere('subtotal', 'like', "%{$search}%")
                    ->orWhereHas('lead', function ($qa) use ($search) {
                        $qa->where('name', 'like', "%{$search}%");
                    });
            });
        }
        // Kalau ada leadId
        if (!is_null($leadId)) {
            $query->whereHas('leads', function (Builder $leadQuery) use ($leadId) {
                $leadQuery->where('leads.id', '=', $leadId);
            });
        }

        return $query;
    }

    /**
     * Apply multiple sort instructions as ['col1'=>'asc','col2'=>'desc']
     */
    public function scopeSorts(Builder $query, array $sorts): Builder
    {
        foreach ($sorts as $column => $dir) {
            $direction = strtolower($dir) === 'asc' ? 'asc' : 'desc';
            if (Schema::hasColumn($this->getTable(), $column)) {
                $query->orderBy($column, $direction);
            }
        }

        return $query;
    }

    public function send(): void
    {
        $this->update([
            'status' => AgreementStatusEnum::SENT,
            'sent_at' => now(),
        ]);
    }

    public function accept(): void
    {
        $this->update([
            'status' => AgreementStatusEnum::ACCEPTED,
            'accepted_at' => now(),
        ]);
    }

    public function reject(): void
    {
        $this->update([
            'status' => AgreementStatusEnum::REJECTED,
            'rejected_at' => now(),
        ]);
    }

    public function revise(): void
    {
        $this->update([
            'status' => AgreementStatusEnum::REVISED,
            'revised_at' => now(),
        ]);
    }
}
