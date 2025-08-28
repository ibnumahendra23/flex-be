<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Support extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'company_id',
        'message',
        'status',
        'priority',
        'assigned_to',
    ];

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
        $lastTicket = self::withTrashed()->latest('id')->first();
        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, 8);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return "#ticket-{$newNumber}";
    }
}
