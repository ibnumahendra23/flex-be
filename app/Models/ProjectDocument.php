<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectDocument extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'project_id',
        'type',
        'type_id',
        'path',
        'url',
        'name'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function quoteAttachments(): HasManyThrough
    {
        return $this->hasManyThrough(
            QuoteAttachment::class, // Model tujuan akhir
            Quote::class,           // Model perantara
            'id',                   // Foreign key di model Quote yang mengacu ke ProdukDocument (biasanya 'id')
            'quote_id',             // Foreign key di QuoteAttachment yang mengacu ke Quote
            'type_id',             // Foreign key di ProdukDocument yang mengacu ke Quote
            'id'                    // Primary key di Quote
        );
    }

    public function agreementAttachments(): HasManyThrough
    {
        return $this->hasManyThrough(
            AgreementAttachment::class, // Model tujuan akhir
            Agreement::class,           // Model perantara
            'id',                   // Foreign key di model Quote yang mengacu ke ProdukDocument (biasanya 'id')
            'agreement_id',             // Foreign key di QuoteAttachment yang mengacu ke Quote
            'type_id',             // Foreign key di ProdukDocument yang mengacu ke Quote
            'id'                    // Primary key di Quote
        );
    }

    public function invoiceAttachments(): HasManyThrough
    {
        return $this->hasManyThrough(
            InvoiceAttachment::class, // Model tujuan akhir
            Invoice::class,           // Model perantara
            'id',                   // Foreign key di model Quote yang mengacu ke ProdukDocument (biasanya 'id')
            'invoice_id',             // Foreign key di QuoteAttachment yang mengacu ke Quote
            'type_id',             // Foreign key di ProdukDocument yang mengacu ke Quote
            'id'                    // Primary key di Quote
        );
    }
}
