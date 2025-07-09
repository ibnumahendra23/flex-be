<?php

namespace App\Enums;

enum ProjectStatusEnum: string
{
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case ONHOLD = 'onhold';
    case CANCELLED = 'cancelled';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    /**
     * Get the status label.
     *
     * @return string
     */
    public function label(): string
    {
        return __('module.project.status.' . $this->value);
    }
}
