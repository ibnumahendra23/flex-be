<?php

namespace App\Enums;

enum CalculatorMaterialCategoryEnum: string
{
    case ROOF_TILES = 'roof_tiles';
    case SLOPING_ROOF = 'sloping_roof';
    case FLAT_ROOF = 'flat_roof';
    case ROOF_DUCT = 'roof_duct';
    case WATER_DRAINAGE = 'water_drainage';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.calculator.material.category.' . $this->value);
    }
}
