<?php

namespace App\Enums;

enum CalculatorMaterialUnitEnum: string
{
    case M2 = 'm2';
    case M = 'm';
    case PCS = 'pcs';
    case LITER = 'liter';
    case KG = 'kg';
    case CLOCK = 'clock';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.admin.calculator.material.unit.' . $this->value);
    }
}
