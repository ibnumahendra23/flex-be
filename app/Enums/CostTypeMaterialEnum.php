<?php

namespace App\Enums;

enum CostTypeMaterialEnum: string
{
    case MATERIAL = 'material';
    case TRANSPORT = 'transport';
    case TOOLS = 'tools';
    case SUBCONTRACTOR = 'subcontractor';
    case OFFICE = 'office';
    case SOFTWARE = 'software';
    case MARKETING = 'marketing';
    case TRAINING = 'training';
    case MAINTENANCE = 'maintenance';
    case UTILITIES = 'utilities';
    case INSURANCE = 'insurance';
    case OTHER = 'other';
    
    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.cost.type.material.status.' . $this->value);
    }
}
