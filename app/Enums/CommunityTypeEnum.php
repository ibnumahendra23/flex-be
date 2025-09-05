<?php

namespace App\Enums;

enum CommunityTypeEnum: string
{
    case GENERAL = 'general';
    case STAFF_WANTED = 'staff wanted';
    case PROJECT_SHOWCASE = 'project showcase';
    case OUTSOURCE_WOKR = 'outsource work';
    case TECHNICAL_ADVICE = 'technical advice';
    case LEGAL_ADVICE = 'legal advice';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.community.type.' . $this->value);
    }
}
