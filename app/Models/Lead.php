<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';

    protected $guarded = ['id'];

    public function scopeFilter($query, array $filters)
    {
        $search = $filters['search'] ?? null;
        $date = $filters['date'] ?? [];
        $searchDecimal = str_replace(',', '.', $search);

        if ($search) {
            $query->where(function ($q) use ($search, $searchDecimal) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if (!empty($date['start_date'])) {
            $startDate = \Carbon\Carbon::parse($date['start_date'])->startOfDay()->format('Y-m-d');
            $query->where(function ($q) use ($startDate) {
                $q->whereDate('start_date', '=', $startDate)
                    ->orWhereDate('created_at', '=', $startDate);
            });
        }

        return $query;
    }

    public function address()
    {
        return $this->hasOne(LeadAddress::class, 'lead_id', 'id');
    }
}
