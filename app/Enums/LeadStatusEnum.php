<?php

namespace App\Enums;

enum LeadStatusEnum: string
{
    case NEW_LEAD = 'new_lead';
    case APPOINTMENT_SCHEDULED = 'appointment_scheduled';
    case LEGAL_CASE_ONGOING = 'legal_case_ongoing';
    case SATISFIED_CUSTOMER = 'satisfied_customer';
    case OUTSTANDING_PAYMENT = 'outstanding_payment';
    case RUNNING_DIRECT_DEBT = 'running_direct_debt';
    case WARRANTY_APPOINTMENT = 'warranty_appointment';
    // case IN_PROGRESS = 'in_progress';
    // case CONVERTED = 'converted';
    // case LOST = 'lost';
    // case ARCHIVED = 'archived';
    // case FOLLOW_UP = 'follow_up';
    // case NOT_INTERESTED = 'not_interested';
    // case CONTACTED = 'contacted';
    // case QUALIFIED = 'qualified';
    // case UNQUALIFIED = 'unqualified';
    // case PENDING = 'pending';
    // case CLOSED = 'closed';
    // case ACCEPTED = 'accepted';
    // case REJECTED = 'rejected';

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
        return __('module.lead.status.' . $this->value);
    }
}
