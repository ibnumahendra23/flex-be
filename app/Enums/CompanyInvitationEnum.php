<?php

namespace App\Enums;

enum CompanyInvitationEnum: string
{
    case INVITED = 'invited';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';
    case RESENDED = 'resended';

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
