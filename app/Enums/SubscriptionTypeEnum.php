<?php

namespace App\Enums;

enum SubscriptionTypeEnum: string
{
   case TRIAL = 'trial';
   case MONTHLY = 'monthly';
   case YEARLY = 'yearly';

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
      return __('module.subscription.type.' . $this->value);
   }
}
