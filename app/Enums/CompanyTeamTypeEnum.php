<?php

namespace App\Enums;

enum CompanyTeamTypeEnum: string
{
    case SALES = 'sales';
    case Executive = 'executive';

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
        return __('module.company.team.type.' . $this->value);
    }
}
