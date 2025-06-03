<?php

namespace App\Models;

use App\Enums\InvoiceStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'user_id',
        'title',
        'description',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'status',
        'due_date',
        'issue_date',
        'payment_terms',
        'notes',
        'sent_at',
        'paid_at'
    ];

    protected $casts = [
        'status' => InvoiceStatusEnum::class,
        'issue_date' => 'date',
        'due_date' => 'date',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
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

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items->sum('total_price');
        $this->tax_amount = $this->subtotal * ($this->tax_rate / 100);
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount;
    }

    public function generateInvoiceNumber(): string
    {
        $year = now()->year;
        $lastInvoice = static::whereYear('created_at', $year)
            ->orderByDesc('created_at')
            ->first();
        
        $number = $lastInvoice ? (int) substr($lastInvoice->invoice_number, -4) + 1 : 1;
        
        return "INV-{$year}-" . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
