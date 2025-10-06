<?php

namespace App\Enums;

enum WebhookTypeEnum: string
{
    case TRUST = 'trust';
    case GENERIC_WEBHOOK = 'generic_webhook';
    case CUSTOM_API = 'custom_api';

    public static function values(): array
    {
        return array_map(fn(self $status) => $status->value, self::cases());
    }

    public function label(): string
    {
        return __('module.setting.webhook.status.' . $this->value);
    }
}
