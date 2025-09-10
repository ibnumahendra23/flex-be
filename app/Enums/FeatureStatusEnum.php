<?php

namespace App\Enums;

enum FeatureStatusEnum: string
{
    case IDEA = 'idea';
    case PLANNED = 'planned';
    case IN_DEVELOPMENT = 'in_development';
    case BETA = 'beta';
    case ROLLOUT = 'rollout';
    case REJECTED = 'rejected';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.admin.feature.status.' . $this->value);
    }
}
