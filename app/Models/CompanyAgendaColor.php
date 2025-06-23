<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyAgendaColor extends Model
{
    use HasFactory;
	use HasUuids;

    protected $fillable = [
        'company_id',
        'title',
        'color',
    ];
}
