<?php

namespace App\Models;

use App\Enums\InvoiceStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

/**
 * Class Invoice
 * 
 * @property string $id
 * @property string $invoice_number
 * @property string|null $project_id
 * @property string $company_id
 * @property string $user_id
 * @property string $title
 * @property string|null $description
 * @property float $subtotal
 * @property float $tax_rate
 * @property float $tax_amount
 * @property float $discount_amount
 * @property float $total_amount
 * @property InvoiceStatusEnum $status
 * @property Carbon|null $due_date
 * @property Carbon $issue_date
 * @property string|null $payment_terms
 * @property string|null $notes
 * @property Carbon|null $sent_at
 * @property Carbon|null $paid_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Company $company
 * @property Project|null $project
 * @property User $user
 * @property InvoiceItem[] $items
 */
class Invoice extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasUuids;

    protected $table = 'invoices';
    public $incrementing = false;

    protected $fillable = [
        'invoice_number',
        'project_id',
        'company_id',
        'description',
        'payment_date',
        'expiration_date',
        'status',
        'notes',
        'subtotal',
        'vat_amount',
        'discount_amount',
        'discount_type',
        'total_inc_vat',
        'sent_at',
        'paid_at',
        'total_amount',
        'signature_customer',
        'accepted_at',
        'rejected_at',
        'revised_at',
        'pipeline_id',
        'stripe_invoice_id',
        'hosted_invoice_url',
        'created_by',
        'pdf_url',
        'pdf_path'
    ];

    protected $casts = [
        'status' => InvoiceStatusEnum::class,
        'issue_date' => 'date',
        'payment_date' => 'date',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_inc_vat' => 'decimal:2',
    ];

    protected $hidden = [
        'stripe_invoice_id'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function leads()
    {
        return $this->hasMany(InvoiceLead::class);
    }

    public function lead()
    {
        return $this->belongsToMany(Lead::class, 'invoice_leads', 'invoice_id', 'lead_id');
    }

    public function address(): HasOne
    {
        return $this->hasOne(InvoiceAddress::class);
    }

    public function invoiceAttachments()
    {
        return $this->hasMany(InvoiceAttachment::class);
    }

    public function invoiceRevisions(): HasMany
    {
        return $this->hasMany(InvoiceRevision::class);
    }

    public function activities()
    {
        return $this->morphMany(LeadActivity::class, 'activityable');
    }

    public function pipelines()
    {
        return $this->morphMany(Pipeline::class, 'moduleable');
    }

    // public function calculateTotals(): void
    // {
    //     $this->subtotal = $this->items->sum('total_price');
    //     $this->tax_amount = $this->subtotal * ($this->tax_rate / 100);
    //     $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount;
    // }

    public static function generateInvoiceNumber(): string
    {
        $year = now()->year;
        $lastInvoice = self::where('invoice_number', 'like', "FACT-{$year}-%")->withTrashed()->latest('id')->first();
        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "FACT-{$year}-{$newNumber}";
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = self::generateInvoiceNumber();
            }
            // if (empty($invoice->expiration_date)) {
            //     $invoice->expiration_date = now()->addDays(30)->format('Y-m-d');
            // }
        });
    }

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

    /**
     * Apply any filters in the form ['status'=>'new', 'category'=>'X', …].
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value === null || $value === '' || $value === 'all') {
                continue;
            }
            if (is_array($value) && count($value) === 2 && $value[0] && $value[1]) {
                $query->whereBetween($field, [$value[0], $value[1]]);
            } else {
                // Default: where biasa
                $query->where($field, $value);
            }
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $search, ?string $leadId): Builder
    {
        if (strlen(trim($search)) === 0) {
            return $query;
        }

        // Kalau ada search
        if ($search !== '') {
            $search  = str_replace(',', '.', $search);

            $query->where(function (Builder $q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('total_inc_vat', 'like', "%{$search}%")
                        ->orWhere('payment_date', 'like', "%{$search}%")
                        ->orWhere('expiration_date', 'like', "%{$search}%")
                        ->orWhereHas('lead', function ($leadQuery) use ($search) {
                            $leadQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('leads.id', "{$search}");
                        });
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

    public function send(): void
    {
        $this->update([
            'status' => InvoiceStatusEnum::SENT,
            'sent_at' => now(),
        ]);
    }
    public function accept(): void
    {
        $this->update([
            'status' => InvoiceStatusEnum::ACCEPTED,
            'accepted_at' => now(),
        ]);
    }

    public function reject(): void
    {
        $this->update([
            'status' => InvoiceStatusEnum::REJECTED,
            'rejected_at' => now(),
        ]);
    }

    public function revise(): void
    {
        $this->update([
            'status' => InvoiceStatusEnum::REVISED,
            'revised_at' => now(),
        ]);
    }
}
