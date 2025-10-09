<?php

namespace App\Enums;

enum AppointmentStatusEnum: string
{
    case SCHEDULED = 'scheduled';
    case COMPLETED = 'completed';
    case QUOTE_REQUEST = 'quote_request';
    case WARRANTY = 'warranty';
    case NEW_ASSIGNMENT = 'new_assignment';
    case EXTRA_ASSIGNMENT = 'extra_assignment';
    case CANCELLED = 'canceled';
    case RESCHEDULED = 'rescheduled';
    case FAILED = 'failed';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.appointment.status.' . $this->value);
    }
}
