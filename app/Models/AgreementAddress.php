<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AgreementAddress extends Model
{
    use HasFactory;
	use HasUuids;
    
    protected $table = 'agreement_addresses';

    protected $fillable = [
        'agreement_id',
        'street',
        'postal_code',
        'house_number',
        'house_number_addition',
        'city',
        'province'
    ];

    public function agreement()
    {
        return $this->belongsTo(Agreement::class);
    }
}
