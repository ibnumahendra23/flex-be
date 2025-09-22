<?php

namespace App\Enums;

enum CalculatorMaterialTypeEnum: string
{
    case CERAMIC_ROOF_TILES = 'ceramic_roof_tiles';
    case CONCRETE_ROOF_TILES = 'concrete_roof_tiles';
    case SPENGLER_SCREW = 'spengler_screw';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.calculator.material.type.' . $this->value);
    }
}
