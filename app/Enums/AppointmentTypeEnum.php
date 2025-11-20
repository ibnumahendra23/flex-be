<?php

namespace App\Enums;

enum AppointmentTypeEnum: string
{
    case QUOTATION = 'quotation';
    case INSTALATION = 'instalation';
    case WARRANTY = 'warranty';
    case CREDIT = 'credit';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.appointment.type.' . $this->value);
    }
}
