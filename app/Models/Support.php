<?php

namespace App\Models;

use Auth;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class Support extends Model
{
    use HasUuids;

    protected $fillable = [
        'ticket_number',
        'company_id',
        'user_id',
        'subject',
        'status',
        'priority',
        'category',
        'tags',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function messages()
    {
        return $this->hasMany(SupportMessage::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = self::generateTicketNumber();
            }
        });
    }

    /**
     * Generate unique quote number
     */
    public static function generateTicketNumber(): string
    {
        $authUser = Auth::user();
        $company = $authUser->mainCompany();

        $lastTicket = self::where('company_id', $company->id)->latest('id')->first();
        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, 8);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "#ticket-{$newNumber}";
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {

        $search = str_replace(',', '.', $search);

        $query->where(function (Builder $q) use ($search) {
            $q->where('ticket_number', 'like', "%{$search}%")
            ->orWhere('subject', 'like', "%{$search}%")
            ->orWhere('status', 'like', "%{$search}%")
            ->orWhere('priority', 'like', "%{$search}%")
            ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
            })
            ->orWhereHas('company', function (Builder $companyQuery) use ($search) {
                $companyQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
            });
        });

        return $query;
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
            if (Schema::hasColumn($this->getTable(), $field)) {
                $query->where($field, $value);
            }
        }

        return $query;
    }
}
