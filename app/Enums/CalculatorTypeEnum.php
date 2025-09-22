<?php

namespace App\Enums;

enum CalculatorTypeEnum: string
{
    case PLAT = 'plat';
    case DIAGONALLY = 'diagonally';
    case ROOF = 'roof';
    case OTHER = 'other';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.admin.calculator.type.' . $this->value);
    }
}
