<?php

namespace App\Enums;

enum PipelineCategoryEnum: string
{
    case NEW_LEAD = 'new_lead';
    case CALLBACK_LIST = 'callback_list';
    case FOLLOW_UP_QUOTE = 'follow_up_quote';
    case FOLLOW_UP_INVOICE = 'follow_up_invoice';
    case GUARANTEED_SCHEDULE = 'guaranteed_schedule';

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
        return __('module.pipeline.category.' . $this->value);
    }
}
